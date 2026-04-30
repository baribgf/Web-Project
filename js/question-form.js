const answersWrap = document.getElementById('answers-wrap');

function addAnswer() {
    const index = answersWrap.children.length;
    const row = document.createElement('div');
    row.className = 'row g-2 mb-2';
    row.innerHTML = `
        <div class="col-md-8">
            <input name="answers[]" class="form-control" placeholder="Answer option" required>
        </div>
        <div class="col-md-3 d-flex align-items-center">
            <div class="form-check">
                <input id="correct-${index}" class="form-check-input correct-toggle" type="checkbox" name="correct_multi[]" value="${index}">
                <label for="correct-${index}" class="form-check-label">Correct</label>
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

    const isScq = document.getElementById('question-type')?.value === 'SCQ';
    if (isScq) {
        row.querySelector('.correct-toggle').type = 'radio';
        row.querySelector('.correct-toggle').name = 'correct_single';
    }
}

const addAnswerBtn = document.getElementById('add-answer-btn');
if (answersWrap && addAnswerBtn) {
    addAnswerBtn.addEventListener('click', addAnswer);
}

addAnswer(); // Add initial answer field
addAnswer(); // Add second answer field for better UX
