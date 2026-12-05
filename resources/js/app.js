import Inputmask from 'inputmask';
import './bootstrap';

document.addEventListener('DOMContentLoaded', function () {
    const phoneInputs = document.querySelectorAll('input[name="phone"]');
    phoneInputs.forEach(function(input) {
        Inputmask({
            mask: '+7 (999) 999-99-99',
            placeholder: '+7 (___) ___-__-__',
            showMaskOnHover: false,
        }).mask(input);
    });
});
