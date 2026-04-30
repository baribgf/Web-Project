import './common.js';

const typeSelect = document.getElementById('question-type');
if (typeSelect) {
    const syncCorrectInputs = () => {
        const isScq = typeSelect.value === 'SCQ';
        const checks = document.querySelectorAll('.correct-toggle');

        checks.forEach((check) => {
            check.type = isScq ? 'radio' : 'checkbox';
            check.name = isScq ? 'correct_single' : 'correct_multi[]';
            if (!isScq) {
                check.checked = check.dataset.checked === '1';
            }
        });
    };

    typeSelect.addEventListener('change', syncCorrectInputs);
    syncCorrectInputs();
}
