(() => {
    const toggle = document.querySelector('.nav-toggle');
    const nav = document.querySelector('.main-nav');
    if (toggle && nav) {
        toggle.addEventListener('click', () => {
            const open = nav.classList.toggle('nav-open');
            toggle.setAttribute('aria-expanded', String(open));
        });
    }

    document.querySelectorAll('[data-confirm]').forEach((element) => {
        if (element.tagName === 'FORM') {
            element.addEventListener('submit', (event) => {
                if (!window.confirm(element.dataset.confirm)) event.preventDefault();
            });
        } else {
            element.addEventListener('click', (event) => {
                if (!window.confirm(element.dataset.confirm)) event.preventDefault();
            });
        }
    });

    document.querySelectorAll('[data-clear-form]').forEach((button) => {
        button.addEventListener('click', () => {
            const form = button.closest('form');
            if (!form) return;
            form.querySelectorAll('input:not([type="hidden"]), textarea').forEach((field) => {
                if (field.type === 'checkbox' || field.type === 'radio') field.checked = false;
                else field.value = '';
                field.dispatchEvent(new Event('input', {bubbles: true}));
            });
            form.querySelectorAll('select').forEach((field) => {
                field.selectedIndex = 0;
                field.dispatchEvent(new Event('change', {bubbles: true}));
            });
        });
    });

    const gender = document.getElementById('animal-gender');
    const birth = document.getElementById('animal-birth');
    const age = document.getElementById('animal-age');
    const ageData = document.getElementById('age-options');
    const initialAge = document.getElementById('animal-initial-age');
    if (gender && birth && age && ageData) {
        const options = JSON.parse(ageData.textContent);
        const saved = initialAge ? JSON.parse(initialAge.textContent) : '';
        const refreshAges = (selected = '') => {
            const list = options[gender.value] || [];
            age.replaceChildren();
            const placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.textContent = 'Selecione';
            age.append(placeholder);
            list.forEach((value) => {
                const option = document.createElement('option');
                option.value = value;
                option.textContent = value;
                age.append(option);
            });
            if (selected && list.includes(selected)) age.value = selected;
        };
        const calculatedAge = () => {
            if (!birth.value) return '';
            const born = new Date(`${birth.value}T00:00:00`);
            const now = new Date();
            if (Number.isNaN(born.getTime()) || born > now) return '';
            let months = (now.getFullYear() - born.getFullYear()) * 12 + now.getMonth() - born.getMonth();
            if (now.getDate() < born.getDate()) months--;
            if (gender.value === 'FEMEA' && months <= 2) return '0 A 2 MESES';
            if (gender.value === 'FEMEA' && months <= 8) return '3 A 8 MESES';
            if (gender.value === 'FEMEA' && months <= 12) return '9 A 12 MESES';
            if (months <= 12) return '0 A 12 MESES';
            if (months <= 24) return '13 A 24 MESES';
            if (months <= 36) return '25 A 36 MESES';
            return 'ACIMA DE 36 MESES';
        };
        refreshAges(saved);
        gender.addEventListener('change', () => refreshAges(calculatedAge()));
        birth.addEventListener('change', () => {
            const result = calculatedAge();
            if (result) refreshAges(result);
        });
    }

    const count = document.getElementById('lot-count');
    const weight = document.getElementById('lot-weight');
    const average = document.getElementById('lot-average');
    const updateAverage = () => {
        if (!count || !weight || !average) return;
        const heads = Number(count.value);
        const total = Number(weight.value.replace(',', '.'));
        average.value = heads > 0 && weight.value !== '' && total >= 0 ? (total / heads).toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2}) : '';
    };
    if (count && weight && average) {
        count.addEventListener('input', updateAverage);
        weight.addEventListener('input', updateAverage);
        updateAverage();
    }
})();
