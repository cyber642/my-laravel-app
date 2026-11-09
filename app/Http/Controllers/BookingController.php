<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\GamePlace;
use App\Models\Place;
use App\Models\Tariff;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class BookingController
{
    public function index()
    {
        $bookings = Booking::with(['user', 'place'])->get();

        return view('booking.index', compact('bookings'));
    }

    public function create()
    {
        $users = User::all();
        $tariffs = Tariff::all();
        $places = Place::all();

        return view('booking.create', compact('users', 'tariffs', 'places'));
    }

    public function store()
    {
        Booking::create($this->validatedData());
        return redirect()->route('booking.index');
    }

    public function show(Booking $booking)
    {
        return view('booking.show', compact('booking'));
    }

    public function edit(Booking $booking)
    {
        $users = User::all();
        $tariffs = Tariff::all();
        $places = Place::all();

        return view('booking.edit', compact('booking', 'users', 'tariffs', 'places'));
    }

    public function update(Booking $booking)
    {
        $booking->update($this->validatedData($booking));

        return redirect()->route('booking.show', $booking->id);
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();

        return redirect()->route('booking.index');
    }

    private function validatedData(?Booking $booking = null): array
    {
        $data = request()->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'place_id' => ['required', 'integer', 'exists:places,id'],
            'tariff_id' => ['required', 'integer', 'exists:tariffs,id'],
            'starts_at' => ['required', 'date_format:Y-m-d\TH:i', 'after_or_equal:now'],
            'ends_at' => ['required', 'date_format:Y-m-d\TH:i', 'after:starts_at'],
            'status' => ['required', 'in:confirmed,completed,cancelled'],
        ], [
            'starts_at.after_or_equal' => 'Начало бронирования не может быть раньше текущей даты и времени.',
        ]);

        if ($data['status'] !== 'cancelled') {
            $overlap = Booking::where('place_id', $data['place_id'])
                ->where('status', '!=', 'cancelled')
                ->where('starts_at', '<', $data['ends_at'])
                ->where('ends_at', '>', $data['starts_at']);

            if ($booking) {
                $overlap->where('id', '!=', $booking->id);
            }

            if ($overlap->exists()) {
                throw ValidationException::withMessages([
                    'place_id' => 'Место уже забронировано на выбранное время.',
                ]);
            }
        }

        return $data;
    }
}
