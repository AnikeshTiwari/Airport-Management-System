// js/app.js - Dynamic UI Interactions

document.addEventListener('DOMContentLoaded', () => {
    // Checkbox chips toggle state
    const chips = document.querySelectorAll('.checkbox-chip');
    chips.forEach(chip => {
        const input = chip.querySelector('input[type="checkbox"]');
        if (input) {
            if (input.checked) chip.classList.add('active');
            chip.addEventListener('click', () => {
                input.checked = !input.checked;
                chip.classList.toggle('active', input.checked);
            });
        }
    });
});

// Dynamic Intermediate Stops Adder for Create Schedule
let stopCount = 0;

function addIntermediateStop() {
    stopCount++;
    const container = document.getElementById('intermediate-stops-container');
    if (!container) return;

    const stopCard = document.createElement('div');
    stopCard.className = 'glass-card';
    stopCard.style.marginBottom = '1rem';
    stopCard.style.padding = '1.25rem';
    stopCard.id = `stop-card-${stopCount}`;

    stopCard.innerHTML = `
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
            <h4 style="font-size: 0.95rem; font-weight: 700; color: var(--accent-cyan);">
                <i class="fa-solid fa-location-dot"></i> Intermediate Stop #${stopCount}
            </h4>
            <button type="button" class="btn btn-danger" style="padding: 0.25rem 0.6rem; font-size: 0.75rem;" onclick="removeIntermediateStop(${stopCount})">
                <i class="fa-solid fa-trash"></i> Remove
            </button>
        </div>
        <div class="grid-3">
            <div class="form-group">
                <label class="form-label">Station City Code</label>
                <input type="text" name="s${stopCount}" class="form-control" placeholder="e.g. PNQ" required uppercase />
            </div>
            <div class="form-group">
                <label class="form-label">Arrival Time</label>
                <input type="time" name="a${stopCount}" class="form-control" required />
            </div>
            <div class="form-group">
                <label class="form-label">Departure Time</label>
                <input type="time" name="d${stopCount}" class="form-control" required />
            </div>
        </div>
    `;

    container.appendChild(stopCard);
    
    const countInput = document.getElementById('stop-count');
    if (countInput) countInput.value = stopCount;
}

function removeIntermediateStop(id) {
    const card = document.getElementById(`stop-card-${id}`);
    if (card) {
        card.remove();
    }
}
