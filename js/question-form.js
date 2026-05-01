const answersWrap = document.getElementById('answers-wrap');
const questionTypeSelect = document.getElementById('question-type');

function syncAnswerControls() {
    if (!answersWrap) {
        return;
    }

    const isScq = questionTypeSelect?.value === 'SCQ';

    Array.from(answersWrap.querySelectorAll('.answer-row')).forEach((row, index) => {
        const input = row.querySelector('.correct-toggle');
        const label = row.querySelector('.correct-label');

        if (!input || !label) {
            return;
        }

        if (isScq) {
            input.type = 'radio';
            input.name = 'correct_single';
            input.value = String(index);
            label.textContent = 'Mark correct';
        } else {
            input.type = 'checkbox';
            input.name = 'correct_multi[]';
            input.value = String(index);
            label.textContent = 'Correct';
        }
    });
}

function addAnswer() {
    const index = answersWrap.children.length;
    const row = document.createElement('div');
    row.className = 'row g-2 mb-2 answer-row';
    row.innerHTML = `
        <div class="col-md-8">
            <input name="answers[]" class="form-control" placeholder="Answer option" required>
        </div>
        <div class="col-md-3 d-flex align-items-center">
            <div class="form-check">
                <input id="correct-${index}" class="form-check-input correct-toggle" type="checkbox" name="correct_multi[]" value="${index}">
                <label for="correct-${index}" class="form-check-label correct-label">Correct</label>
            </div>
        </div>
        <div class="col-md-1 d-flex align-items-center">
            <button onClick="this.closest('.row').remove();" type="button" class="btn btn-sm btn-outline-danger remove-answer">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                    class="bi bi-x-lg" viewBox="0 0 16 16">
                    <path
                        d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z" />
                </svg>
            </button>
        </div>
    `;
    answersWrap.appendChild(row);
    syncAnswerControls();
}

const addAnswerBtn = document.getElementById('add-answer-btn');
if (answersWrap && addAnswerBtn) {
    addAnswerBtn.addEventListener('click', addAnswer);
}

if (questionTypeSelect) {
    questionTypeSelect.addEventListener('change', syncAnswerControls);
}

addAnswer(); // Add initial answer field
addAnswer(); // Add second answer field for better UX
