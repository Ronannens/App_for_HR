(function () {
    'use strict';

    // ---------- Маски ввода ----------

    function digitsOf(value) {
        return String(value).replace(/\D/g, '');
    }

    // 4510123456 -> "4510 123456"
    function passportDigits(raw) {
        return digitsOf(raw).slice(0, 10);
    }

    function formatPassport(d) {
        return d.length > 4 ? d.slice(0, 4) + ' ' + d.slice(4) : d;
    }

    // Из введённого/вставленного текста достаёт 10 цифр без кода страны.
    function phoneDigits(raw) {
        var d = digitsOf(raw);
        if (/^\s*\+7/.test(raw)) {
            d = d.slice(1);                      // «+7» уже есть в маске
        } else if (d.length > 10 && (d[0] === '7' || d[0] === '8')) {
            d = d.slice(1);                      // вставили 8916... или 7916...
        }
        return d.slice(0, 10);
    }

    // 9161234567 -> "+7 (916) 123-45-67" (закрывающие символы — только когда есть следующая цифра)
    function formatPhone(d) {
        if (!d) { return ''; }
        var out = '+7 (' + d.slice(0, 3);
        if (d.length > 3) { out += ') ' + d.slice(3, 6); }
        if (d.length > 6) { out += '-' + d.slice(6, 8); }
        if (d.length > 8) { out += '-' + d.slice(8, 10); }
        return out;
    }

    // Позиция курсора сразу после n-й цифры (skip — длина неизменяемого префикса).
    function caretAfterDigits(value, n, skip) {
        var count = 0;
        if (n === 0) { return Math.min(skip, value.length); }
        for (var i = skip; i < value.length; i++) {
            if (/\d/.test(value[i])) {
                count++;
                if (count === n) { return i + 1; }
            }
        }
        return value.length;
    }

    var masks = {
        passport: { toDigits: passportDigits, format: formatPassport, skip: 0 },
        phone:    { toDigits: phoneDigits,    format: formatPhone,    skip: 4 }
    };

    function applyMask(input, mask) {
        var caret = input.selectionStart;
        var digitsBefore = mask.toDigits(input.value.slice(0, caret === null ? input.value.length : caret)).length;

        input.value = mask.format(mask.toDigits(input.value));

        if (document.activeElement === input && caret !== null) {
            var pos = caretAfterDigits(input.value, digitsBefore, mask.skip);
            input.setSelectionRange(pos, pos);
        }
    }

    function initMasks() {
        var inputs = document.querySelectorAll('input[data-mask]');
        for (var i = 0; i < inputs.length; i++) {
            (function (input) {
                var mask = masks[input.getAttribute('data-mask')];
                if (!mask) { return; }
                input.addEventListener('input', function () { applyMask(input, mask); });
                if (input.value) { input.value = mask.format(mask.toDigits(input.value)); }
            })(inputs[i]);
        }
    }

    // ---------- Подтверждение действий и автоотправка фильтров ----------

    document.addEventListener('submit', function (event) {
        var message = event.target.getAttribute && event.target.getAttribute('data-confirm');
        if (message && !window.confirm(message)) {
            event.preventDefault();
        }
    });

    document.addEventListener('change', function (event) {
        var el = event.target;
        if (el.matches && el.matches('[data-autosubmit]') && el.form) {
            el.form.submit();
        }
    });

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initMasks);
    } else {
        initMasks();
    }

    // Для проверки масок вне браузера (node).
    if (typeof window !== 'undefined') {
        window.HrMasks = { passportDigits: passportDigits, formatPassport: formatPassport, phoneDigits: phoneDigits, formatPhone: formatPhone };
    }
})();
