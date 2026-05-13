/**
 * JavaScript для ColorDance Festival
 */

// Динамическое добавление полей участников коллектива
function addTeamMember() {
    const container = document.getElementById('teamMembersContainer');
    if (!container) return;
    
    const index = container.children.length;
    const div = document.createElement('div');
    div.className = 'input-group mb-2 dynamic-field';
    div.innerHTML = `
        <input type="text" class="form-control" name="team_members[]" placeholder="ФИО участника" required>
        <button type="button" class="btn btn-outline-danger" onclick="removeField(this)">
            <i class="fas fa-trash"></i>
        </button>
    `;
    container.appendChild(div);
}

// Динамическое добавление танцевальных номеров
function addDanceNumber() {
    const container = document.getElementById('danceNumbersContainer');
    if (!container) return;
    
    const div = document.createElement('div');
    div.className = 'row g-2 mb-2 dynamic-field align-items-end';
    div.innerHTML = `
        <div class="col-md-8">
            <input type="text" class="form-control" name="dance_numbers_name[]" placeholder="Название номера" required>
        </div>
        <div class="col-md-3">
            <select class="form-select" name="dance_numbers_league[]" required>
                <option value="">Выберите лигу</option>
                <option value="PRO">PRO</option>
                <option value="STARTER">STARTER</option>
                <option value="CHILDREN">CHILDREN</option>
                <option value="OPEN">OPEN</option>
                <option value="SOLO">SOLO</option>
                <option value="DUO">DUO</option>
            </select>
        </div>
        <div class="col-md-1">
            <button type="button" class="btn btn-outline-danger w-100" onclick="removeField(this)">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    `;
    container.appendChild(div);
}

// Удаление поля
function removeField(button) {
    button.closest('.input-group, .row').remove();
}

// Переключение полей для индивидуального/коллективного участия
function toggleParticipantType() {
    const type = document.querySelector('input[name="participant_type"]:checked');
    if (!type) return;
    
    const teamFields = document.getElementById('teamFields');
    const individualFields = document.getElementById('individualFields');
    
    if (type.value === 'team') {
        teamFields.classList.remove('d-none');
        individualFields.classList.add('d-none');
        
        // Добавляем требуемые атрибуты для полей команды
        document.querySelectorAll('#teamFields input[required-team]').forEach(input => {
            input.setAttribute('required', 'required');
        });
    } else {
        teamFields.classList.add('d-none');
        individualFields.classList.remove('d-none');
        
        // Убираем требуемые атрибуты для полей команды
        document.querySelectorAll('#teamFields input[required-team]').forEach(input => {
            input.removeAttribute('required');
        });
    }
}

// Инициализация при загрузке страницы
document.addEventListener('DOMContentLoaded', function() {
    // Инициализация переключателя типа участия
    const participantTypeRadios = document.querySelectorAll('input[name="participant_type"]');
    participantTypeRadios.forEach(radio => {
        radio.addEventListener('change', toggleParticipantType);
    });
    
    // Вызываем один раз при загрузке
    toggleParticipantType();
    
    // Анимация появления элементов при скролле
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in-up');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    document.querySelectorAll('.card, .gallery-item').forEach(el => {
        el.style.opacity = '0';
        observer.observe(el);
    });
});

// Валидация формы перед отправкой
function validateApplicationForm() {
    const participantType = document.querySelector('input[name="participant_type"]:checked');
    if (!participantType) {
        alert('Выберите тип участия');
        return false;
    }
    
    if (participantType.value === 'team') {
        const teamMembers = document.querySelectorAll('#teamMembersContainer input');
        if (teamMembers.length === 0) {
            alert('Добавьте хотя бы одного участника коллектива');
            return false;
        }
        
        let hasEmpty = false;
        teamMembers.forEach(input => {
            if (!input.value.trim()) hasEmpty = true;
        });
        
        if (hasEmpty) {
            alert('Заполните ФИО всех участников');
            return false;
        }
    }
    
    const danceNumbers = document.querySelectorAll('#danceNumbersContainer .row');
    if (danceNumbers.length === 0) {
        alert('Добавьте хотя бы один танцевальный номер');
        return false;
    }
    
    return true;
}
