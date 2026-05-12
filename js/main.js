/**
 * Neon Dance Festival - Основной JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {
    // Инициализация анимации появления при прокрутке
    initScrollAnimations();
    
    // Инициализация Glightbox для галереи
    initGlightbox();
    
    // Инициализация динамических форм
    initDynamicForms();
});

/**
 * Анимация появления элементов при прокрутке
 */
function initScrollAnimations() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });
    
    document.querySelectorAll('.fade-in').forEach(element => {
        observer.observe(element);
    });
}

/**
 * Инициализация Glightbox для галереи
 */
function initGlightbox() {
    if (typeof GLightbox !== 'undefined') {
        const lightbox = GLightbox({
            selector: '.glightbox',
            touchNavigation: true,
            loop: true,
            autoplayVideos: true
        });
    }
}

/**
 * Инициализация динамических форм
 */
function initDynamicForms() {
    // Кнопки добавления полей
    document.querySelectorAll('.add-field-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const container = this.closest('.dynamic-container');
            const template = container.querySelector('.field-template');
            const fieldsContainer = container.querySelector('.fields-container');
            
            if (template && fieldsContainer) {
                const clone = template.content.cloneNode(true);
                fieldsContainer.appendChild(clone);
            }
        });
    });
    
    // Кнопки удаления полей
    document.querySelectorAll('.remove-field-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const field = this.closest('.dynamic-field');
            if (field) {
                field.remove();
            }
        });
    });
}

/**
 * Добавление танцевального номера
 */
function addDanceNumber() {
    const container = document.getElementById('dance-numbers-container');
    const index = container.querySelectorAll('.dance-number-item').length;
    
    const html = `
        <div class="card dynamic-field mb-3 dance-number-item">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-5">
                        <label class="form-label">Название номера</label>
                        <input type="text" name="numbers[${index}][name]" class="form-control" required placeholder="Например: Весенний вальс">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">Лига</label>
                        <select name="numbers[${index}][league]" class="form-select" required>
                            <option value="">Выберите лигу</option>
                            <option value="PRO">PRO</option>
                            <option value="STARTER">STARTER</option>
                            <option value="CHILDREN">CHILDREN</option>
                            <option value="OPEN">OPEN</option>
                            <option value="SOLO">SOLO</option>
                            <option value="DUO">DUO</option>
                            <option value="GROUP">GROUP</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="button" class="btn btn-danger w-100" onclick="removeDanceNumber(this)">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', html);
}

/**
 * Удаление танцевального номера
 */
function removeDanceNumber(btn) {
    const item = btn.closest('.dance-number-item');
    if (item) {
        item.remove();
    }
}

/**
 * Добавление участника коллектива
 */
function addTeamMember() {
    const container = document.getElementById('team-members-container');
    const index = container.querySelectorAll('.team-member-item').length;
    
    const html = `
        <div class="dynamic-field mb-2 team-member-item">
            <div class="input-group">
                <input type="text" name="members[${index}][full_name]" class="form-control" required placeholder="ФИО участника">
                <button type="button" class="btn btn-danger" onclick="removeTeamMember(this)">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', html);
}

/**
 * Удаление участника коллектива
 */
function removeTeamMember(btn) {
    const item = btn.closest('.team-member-item');
    if (item) {
        item.remove();
    }
}

/**
 * Переключение типа заявки
 */
function toggleApplicationType(type) {
    const individualFields = document.getElementById('individual-fields');
    const teamFields = document.getElementById('team-fields');
    
    if (type === 'individual') {
        individualFields.style.display = 'block';
        teamFields.style.display = 'none';
    } else {
        individualFields.style.display = 'block';
        teamFields.style.display = 'block';
    }
}

/**
 * Печать диплома
 */
function printDiploma(applicationId, type) {
    window.open('/print-diploma.php?id=' + applicationId + '&type=' + type, '_blank');
}

/**
 * Подтверждение действия
 */
function confirmAction(message) {
    return confirm(message);
}

/**
 * Показ уведомления
 */
function showNotification(type, message) {
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    const icon = type === 'success' ? 'check-circle' : 'exclamation-triangle';
    
    const html = `
        <div class="alert alert-${alertClass} alert-neon alert-dismissible fade show" role="alert">
            <i class="bi bi-${icon}"></i> ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    
    document.querySelector('main').insertAdjacentHTML('afterbegin', html);
    
    // Автозакрытие через 5 секунд
    setTimeout(() => {
        const alert = document.querySelector('.alert-dismissible');
        if (alert) {
            alert.remove();
        }
    }, 5000);
}

// Экспорт функций для глобального доступа
window.addDanceNumber = addDanceNumber;
window.removeDanceNumber = removeDanceNumber;
window.addTeamMember = addTeamMember;
window.removeTeamMember = removeTeamMember;
window.toggleApplicationType = toggleApplicationType;
window.printDiploma = printDiploma;
window.confirmAction = confirmAction;
window.showNotification = showNotification;
