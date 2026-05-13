// PrimeTime Clone - Основной JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Инициализация всех компонентов
    initModals();
    initForms();
    initFileUploads();
    initNotifications();
    initDataTable();
});

/**
 * Модальные окна
 */
function initModals() {
    document.querySelectorAll('[data-modal-target]').forEach(trigger => {
        trigger.addEventListener('click', function(e) {
            e.preventDefault();
            const modalId = this.getAttribute('data-modal-target');
            openModal(modalId);
        });
    });

    document.querySelectorAll('[data-modal-close]').forEach(closeBtn => {
        closeBtn.addEventListener('click', function() {
            const modal = this.closest('.modal');
            closeModal(modal.id);
        });
    });

    document.querySelectorAll('.modal').forEach(modal => {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal(this.id);
            }
        });
    });
}

function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = '';
    }
}

/**
 * Формы и валидация
 */
function initForms() {
    // Автоматическое скрытие алертов
    document.querySelectorAll('.alert[data-auto-hide]').forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });

    // Подтверждение действий
    document.querySelectorAll('[data-confirm]').forEach(button => {
        button.addEventListener('click', function(e) {
            const message = this.getAttribute('data-confirm') || 'Вы уверены?';
            if (!confirm(message)) {
                e.preventDefault();
            }
        });
    });

    // Валидация форм
    document.querySelectorAll('form[data-validate]').forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
            }
        });
    });
}

function validateForm(form) {
    let isValid = true;
    
    form.querySelectorAll('[required]').forEach(input => {
        if (!input.value.trim()) {
            showError(input, 'Это поле обязательно для заполнения');
            isValid = false;
        } else {
            clearError(input);
        }
    });

    form.querySelectorAll('input[type="email"]').forEach(input => {
        if (input.value && !isValidEmail(input.value)) {
            showError(input, 'Введите корректный email');
            isValid = false;
        }
    });

    return isValid;
}

function showError(input, message) {
    clearError(input);
    
    input.classList.add('error');
    const errorDiv = document.createElement('div');
    errorDiv.className = 'field-error';
    errorDiv.textContent = message;
    errorDiv.style.color = '#ef4444';
    errorDiv.style.fontSize = '0.75rem';
    errorDiv.style.marginTop = '0.25rem';
    input.parentNode.appendChild(errorDiv);
}

function clearError(input) {
    input.classList.remove('error');
    const errorDiv = input.parentNode.querySelector('.field-error');
    if (errorDiv) {
        errorDiv.remove();
    }
}

function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

/**
 * Загрузка файлов
 */
function initFileUploads() {
    document.querySelectorAll('input[type="file"][data-preview]').forEach(input => {
        input.addEventListener('change', function() {
            const previewId = this.getAttribute('data-preview');
            const preview = document.getElementById(previewId);
            
            if (this.files && this.files[0] && preview) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    if (preview.tagName === 'IMG') {
                        preview.src = e.target.result;
                    } else {
                        preview.innerHTML = `<div class="file-info">
                            <span class="file-name">${this.files[0].name}</span>
                            <span class="file-size">${formatFileSize(this.files[0].size)}</span>
                        </div>`;
                    }
                }.bind(this);
                reader.readAsDataURL(this.files[0]);
            }
        });
    });

    // Drag and drop
    document.querySelectorAll('.dropzone').forEach(dropzone => {
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropzone.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            dropzone.addEventListener(eventName, () => {
                dropzone.classList.add('highlight');
            }, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropzone.addEventListener(eventName, () => {
                dropzone.classList.remove('highlight');
            }, false);
        });

        dropzone.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            const input = dropzone.querySelector('input[type="file"]');
            
            if (input) {
                input.files = files;
                input.dispatchEvent(new Event('change'));
            }
        }
    });
}

function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return Math.round((bytes / Math.pow(k, i)) * 100) / 100 + ' ' + sizes[i];
}

/**
 * Уведомления
 */
function initNotifications() {
    // Обработка flash-сообщений
    window.showNotification = function(type, message) {
        const container = document.getElementById('notifications-container') || createNotificationsContainer();
        
        const notification = document.createElement('div');
        notification.className = `alert alert-${type}`;
        notification.innerHTML = `
            <span>${message}</span>
            <button type="button" class="close-btn" onclick="this.parentElement.remove()">×</button>
        `;
        
        container.appendChild(notification);
        
        setTimeout(() => {
            notification.style.opacity = '0';
            setTimeout(() => notification.remove(), 300);
        }, 5000);
    };
}

function createNotificationsContainer() {
    const container = document.createElement('div');
    container.id = 'notifications-container';
    container.style.cssText = 'position: fixed; top: 1rem; right: 1rem; z-index: 9999; max-width: 400px;';
    document.body.appendChild(container);
    return container;
}

/**
 * Таблицы с данными
 */
function initDataTable() {
    document.querySelectorAll('table[data-sortable]').forEach(table => {
        const headers = table.querySelectorAll('th[data-sortable], th[data-sort-key]');
        
        headers.forEach(header => {
            header.style.cursor = 'pointer';
            header.addEventListener('click', () => sortTable(table, header));
        });
    });
}

function sortTable(table, header) {
    const tbody = table.querySelector('tbody');
    const rows = Array.from(tbody.querySelectorAll('tr'));
    const index = Array.from(header.parentNode.children).indexOf(header);
    const isNumeric = header.getAttribute('data-type') === 'number';
    
    let direction = header.classList.contains('sorted-asc') ? 'desc' : 'asc';
    
    // Сброс сортировки на других заголовках
    header.parentNode.querySelectorAll('th').forEach(th => {
        th.classList.remove('sorted-asc', 'sorted-desc');
    });
    
    header.classList.add(`sorted-${direction}`);
    
    rows.sort((a, b) => {
        const aText = a.children[index].textContent.trim();
        const bText = b.children[index].textContent.trim();
        
        if (isNumeric) {
            return direction === 'asc' 
                ? parseFloat(aText) - parseFloat(bText)
                : parseFloat(bText) - parseFloat(aText);
        }
        
        return direction === 'asc'
            ? aText.localeCompare(bText, 'ru')
            : bText.localeCompare(aText, 'ru');
    });
    
    rows.forEach(row => tbody.appendChild(row));
}

/**
 * AJAX запросы
 */
async function apiRequest(url, options = {}) {
    const defaultOptions = {
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    };

    try {
        const response = await fetch(url, { ...defaultOptions, ...options });
        const data = await response.json();
        
        if (!response.ok) {
            throw new Error(data.message || 'Произошла ошибка');
        }
        
        return data;
    } catch (error) {
        console.error('API Error:', error);
        showNotification('error', error.message);
        throw error;
    }
}

/**
 * Поиск с автозаполнением
 */
function initSearchAutocomplete() {
    document.querySelectorAll('input[data-autocomplete-url]').forEach(input => {
        let debounceTimer;
        
        input.addEventListener('input', function() {
            clearTimeout(debounceTimer);
            
            const query = this.value.trim();
            if (query.length < 2) {
                hideSuggestions(this);
                return;
            }
            
            debounceTimer = setTimeout(async () => {
                try {
                    const url = this.getAttribute('data-autocomplete-url');
                    const data = await apiRequest(`${url}?q=${encodeURIComponent(query)}`);
                    showSuggestions(this, data);
                } catch (error) {
                    console.error('Autocomplete error:', error);
                }
            }, 300);
        });
    });
}

function showSuggestions(input, items) {
    hideSuggestions(input);
    
    if (!items || items.length === 0) return;
    
    const suggestions = document.createElement('div');
    suggestions.className = 'autocomplete-suggestions';
    suggestions.style.cssText = `
        position: absolute;
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 0.375rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        max-height: 300px;
        overflow-y: auto;
        z-index: 1000;
        width: ${input.offsetWidth}px;
    `;
    
    items.forEach(item => {
        const suggestion = document.createElement('div');
        suggestion.className = 'autocomplete-item';
        suggestion.style.cssText = 'padding: 0.5rem 1rem; cursor: pointer;';
        suggestion.textContent = item.label || item.name || item.title;
        suggestion.addEventListener('click', () => {
            input.value = item.label || item.name || item.title;
            if (input.dataset.onSelect) {
                window[input.dataset.onSelect](item);
            }
            hideSuggestions(input);
        });
        suggestions.appendChild(suggestion);
    });
    
    input.parentNode.style.position = 'relative';
    input.parentNode.appendChild(suggestions);
}

function hideSuggestions(input) {
    const suggestions = input.parentNode.querySelector('.autocomplete-suggestions');
    if (suggestions) {
        suggestions.remove();
    }
}

/**
 * Копирование в буфер обмена
 */
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        showNotification('success', 'Скопировано в буфер обмена');
    }).catch(err => {
        console.error('Copy error:', err);
        showNotification('error', 'Не удалось скопировать');
    });
}

/**
 * Печать страницы
 */
function printPage() {
    window.print();
}

/**
 * Экспорт таблицы в CSV
 */
function exportTableToCSV(tableId, filename = 'export.csv') {
    const table = document.getElementById(tableId);
    if (!table) return;
    
    let csv = [];
    const rows = table.querySelectorAll('tr');
    
    rows.forEach(row => {
        const cols = row.querySelectorAll('td, th');
        const rowData = [];
        cols.forEach(col => {
            rowData.push('"' + col.textContent.replace(/"/g, '""') + '"');
        });
        csv.push(rowData.join(','));
    });
    
    downloadCSV(csv.join('\n'), filename);
}

function downloadCSV(csv, filename) {
    const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = filename;
    link.click();
}

console.log('PrimeTime Clone initialized');
