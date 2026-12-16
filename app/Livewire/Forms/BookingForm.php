<?php

namespace App\Livewire\Forms;

use App\Models\Place;
use App\Models\Tariff;
use App\Models\User;
use App\Models\PlaceBlock;
use Livewire\Form;
use App\Models\Booking;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingForm extends Form
{
    public ?Booking $booking = null;
    public $user_id;
    public $place_id;
    public $tariff_id;
    public $starts_at;
    public $ends_at;
    public $status = 'confirmed';

    public function rules()
    {
        return [
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'place_id' => ['required', 'integer', 'exists:places,id'],
            'tariff_id' => ['required', 'integer', 'exists:tariffs,id'],
            'starts_at' => ['required', 'date_format:Y-m-d\TH:i'],
            'ends_at' => ['required', 'date_format:Y-m-d\TH:i', 'after:starts_at'],
            'status' => ['required', 'in:confirmed,completed,cancelled'],
        ];
    }

    public function messages()
    {
        return [
            'starts_at.required' => 'Укажите начало сеанса.',
            'ends_at.required' => 'Укажите окончание сеанса.',
            'ends_at.after' => 'Окончание должно быть позже начала.',
            'starts_at.after_or_equal' => 'Начало бронирования не может быть раньше текущей даты и времени.',
        ];
    }

    private function checkPlaceStatus(Place $place)
    {
        if ($place->status === 'occupied') {
            throw ValidationException::withMessages([
                'form.place_id' => 'Место занято.',
            ]);
        }

        if ($place->status === 'maintenance'){
            throw ValidationException::withMessages([
                'form.place_id' => 'Место находится на обслуживании',
            ]);
        }
    }

    private function checkOverlap()
    {
        $start = Carbon::parse($this->starts_at)->subMinutes(Place::CLEANING_MINUTES);
        $end = Carbon::parse($this->ends_at)->addMinutes(Place::CLEANING_MINUTES);

        $bookings = Booking::where('place_id', $this->place_id)
            ->where('status', '!=', 'cancelled')
            ->where('starts_at', '<', $end)
            ->where('ends_at', '>', $start);

        if ($this->booking) {
            $bookings->where('id', '!=', $this->booking->id);
        }

        if ($bookings->exists()) {
            throw ValidationException::withMessages([
                'form.place_id' => 'Место уже забронировано или требуется время на уборку.',
            ]);
        }

        $blocks = PlaceBlock::where('place_id', $this->place_id)
            ->where('start_at', '<', $end)
            ->where('end_at', '>', $this->starts_at);

        if ($blocks->exists()) {
            throw ValidationException::withMessages([
                'form.place_id' => 'Место заблокировано на выбранное время.',
            ]);
        }
    }

    private function durationMinutes()
    {
        if (!is_string($this->starts_at) || !is_string($this->ends_at)) {
            return 0;
        }

        $start = strtotime($this->starts_at);
        $end = strtotime($this->ends_at);

        return $start && $end ? ($end - $start) / 60 : 0;
    }

    public function totalPrice($hourlyPrice)
    {
        $minutes = $this->durationMinutes();
        if ($hourlyPrice === null || $minutes < 60 || $minutes > 480) {
            return null;
        }

        return (int) round($hourlyPrice * $minutes / 60);
    }

    private function isNightSession()
    {
        if ($this->durationMinutes() <= 0) {
            return false;
        }

        $start = Carbon::parse($this->starts_at);
        $nightStart = $start->copy()->setTime(21, 0);
        if ($start->hour < 6) {
            $nightStart->subDay();
        }

        $nightEnd = $nightStart->copy()->addHours(9);

        return $start >= $nightStart && Carbon::parse($this->ends_at) <= $nightEnd;
    }

    public function availableTariffs($zone)
    {
        $tariffs = Tariff::where('status', 'available')
            ->where(fn ($query) => $query->whereNull('zone')->orWhere('zone', '')->orWhere('zone', $zone));

        if (!$this->isNightSession()) {
            $tariffs->where('is_night', false);
        }

        return $tariffs->orderBy('price')->orderBy('name')->orderBy('id');
    }

    private function checkTariff($hourlyPrice = null)
    {
        $minutes = $this->durationMinutes();
        if ($minutes < 60 || $minutes > 480) {
            throw ValidationException::withMessages(['form.ends_at' => 'Выберите сеанс от 1 до 8 часов.']);
        }

        $zone = Place::whereKey($this->place_id)->value('zone');
        $tariff = $this->availableTariffs($zone)->lockForUpdate()->find($this->tariff_id);

        if (!$tariff || $tariff->price < 0 || ($hourlyPrice !== null && $tariff->price !== $hourlyPrice)) {
            throw ValidationException::withMessages(['form.tariff_id' => 'Тариф недоступен или изменился. Выберите его заново.']);
        }

        return $this->totalPrice($tariff->price);
    }

    private function checkCompletion(?Booking $booking = null)
    {
        if ($this->status !== 'completed') {
            return;
        }

        if (Carbon::parse($this->ends_at)->isFuture() || $booking?->ends_at->isFuture()) {
            throw ValidationException::withMessages([
                'form.status' => 'Завершить бронь можно только после окончания сеанса.',
            ]);
        }
    }

    private function checkAvailability()
    {
        if ($this->status === 'cancelled') {
            return;
        }

        $place = Place::lockForUpdate()->findOrFail($this->place_id);

        $this->checkPlaceStatus($place);
        $this->checkOverlap();
    }

    private function pay(Booking $booking, $price)
    {
        if ($price > 0) {
            $user = User::lockForUpdate()->findOrFail($booking->user_id);
            $meta = ['booking_id' => $booking->id, 'description' => 'Оплата брони №'.$booking->id];

            $this->checkBalance($user, $price);
            $user->withdrawFloat($price, $meta);
        }

        $booking->paid_amount = $price;
        $booking->save();
    }

    private function checkBalance(User $user, $price)
    {
        if (!$user->canWithdrawFloat($price)) {
            throw ValidationException::withMessages([
                'payment' => 'Недостаточно средств. Бронь не создана.',
            ]);
        }
    }

    public function store($price = null)
    {
        $rules = $this->rules();
        $rules['starts_at'][] = 'after_or_equal:now';

        $this->validate($rules);
        $this->checkCompletion();

        $total = DB::transaction(function () use ($price) {
            $this->checkAvailability();
            $total = $this->checkTariff($price);

            $booking = Booking::create([
                'user_id' => $this->user_id,
                'place_id' => $this->place_id,
                'tariff_id' => $this->tariff_id,
                'starts_at' => $this->starts_at,
                'ends_at' => $this->ends_at,
                'status' => $this->status,
            ]);

            if ($price !== null) {
                $this->pay($booking, $total);
            }

            return $total;
        });

        $this->reset();

        return $total;
    }

    public function update()
    {
        $this->validate();

        DB::transaction(function () {

            $booking = Booking::lockForUpdate()->findOrFail($this->booking->id);
            $this->checkCompletion($booking);

            $conditionsChanged = $booking->user_id != $this->user_id
                || $booking->tariff_id != $this->tariff_id
                || $booking->place_id != $this->place_id
                || $booking->starts_at->format('Y-m-d\TH:i') !== $this->starts_at
                || $booking->ends_at->format('Y-m-d\TH:i') !== $this->ends_at;

            if ($booking->paid_amount !== null) {
                if ($booking->status === 'cancelled' || $conditionsChanged) {
                    throw ValidationException::withMessages(['form.status' => 'Для оплаченной брони можно изменить только статус до отмены.']);
                }
                if ($this->status === 'cancelled') {
                    if ($booking->status !== 'confirmed') {
                        throw ValidationException::withMessages(['form.status' => 'Завершённую бронь отменить нельзя.']);
                    }
                    $user = User::lockForUpdate()->findOrFail($booking->user_id);
                    if ($booking->paid_amount > 0) {
                        $user->depositFloat($booking->paid_amount, ['booking_id' => $booking->id, 'description' => 'Возврат за бронь №'.$booking->id]);
                    }
                    $booking->refunded_at = now();
                }
                $booking->status = $this->status;
                $booking->save();
                return;
            }

            if (!$conditionsChanged && $booking->status !== 'cancelled') {
                $booking->update(['status' => $this->status]);
                return;
            }

            $this->checkAvailability();
            $this->checkTariff();

            $booking->update([
                'user_id' => $this->user_id,
                'place_id' => $this->place_id,
                'tariff_id' => $this->tariff_id,
                'starts_at' => $this->starts_at,
                'ends_at' => $this->ends_at,
                'status' => $this->status,
            ]);
        });
    }

    public static function delete($id)
    {
        abort_unless(auth()->user()->hasAnyRole(['admin', 'manager']), 403);

        DB::transaction(function () use ($id) {
            $booking = Booking::lockForUpdate()->findOrFail($id);
            abort_if($booking->paid_amount !== null, 403);
            $booking->delete();
        });
    }
}
