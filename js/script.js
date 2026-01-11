document.addEventListener('DOMContentLoaded', function() {
    const userNameKey = 'taskhub_user_name';
    const nameForm = document.getElementById('nameForm');
    const nameInput = document.getElementById('userNameInput');
    const nameTargets = Array.from(document.querySelectorAll('[data-user-name]'));
    const greetingTargets = Array.from(document.querySelectorAll('[data-user-greeting]'));
    const startBtn = document.getElementById('startBtn');

    const forms = document.querySelectorAll('form');

    function normalizeName(value) {
        return String(value || '').replace(/\s+/g, ' ').trim();
    }

    function applyUserName(name) {
        nameTargets.forEach((el) => {
            el.textContent = name;
        });
        greetingTargets.forEach((el) => {
            el.hidden = false;
        });
    }

    function showFieldError(input, message) {
        input.classList.add('input-invalid');
        input.setAttribute('aria-invalid', 'true');

        const wrapper = input.closest('.form-group');
        if (!wrapper) return;

        let error = wrapper.querySelector('.field-error');
        if (!error) {
            error = document.createElement('div');
            error.className = 'field-error';
            wrapper.appendChild(error);
        }
        error.textContent = message;
    }

    function clearFieldError(input) {
        input.classList.remove('input-invalid');
        input.removeAttribute('aria-invalid');

        const wrapper = input.closest('.form-group');
        if (!wrapper) return;

        const error = wrapper.querySelector('.field-error');
        if (error) error.remove();
    }

    function showFormError(form, message) {
        let box = form.querySelector('.form-error');
        if (!box) {
            box = document.createElement('div');
            box.className = 'form-error';
            form.prepend(box);
        }
        box.textContent = message;
    }

    function clearFormError(form) {
        const box = form.querySelector('.form-error');
        if (box) box.remove();
    }

    forms.forEach(form => {
        const inputs = form.querySelectorAll('input[required], textarea[required]');
        inputs.forEach(input => {
            input.addEventListener('input', function() {
                clearFieldError(input);
                clearFormError(form);
            });
        });

        form.addEventListener('submit', function(event) {
            let isValid = true;
            clearFormError(form);

            inputs.forEach(input => {
                if (!input.value.trim()) {
                    isValid = false;
                    showFieldError(input, 'Field ini wajib diisi.');
                } else {
                    clearFieldError(input);
                }
            });

            if (!isValid) {
                event.preventDefault();
                showFormError(form, 'Mohon lengkapi semua field yang wajib diisi.');
            }
        });
    });

    const params = new URLSearchParams(window.location.search);
    const page = params.get('page') || 'welcome';
    const savedName = normalizeName(localStorage.getItem(userNameKey));

    if (savedName) {
        applyUserName(savedName);
    }

    if (page === 'welcome' && startBtn) {
        startBtn.setAttribute('href', savedName ? 'index.php?page=tasks' : 'index.php?page=name');
    }

    if (page === 'tasks' && !savedName) {
        window.location.replace('index.php?page=name');
        return;
    }

    if (page === 'name' && nameForm && nameInput) {
        nameInput.value = savedName || '';
        setTimeout(() => nameInput.focus(), 0);

        nameForm.addEventListener('submit', function(event) {
            event.preventDefault();
            clearFormError(nameForm);
            clearFieldError(nameInput);

            const name = normalizeName(nameInput.value);
            if (!name) {
                showFieldError(nameInput, 'Nama wajib diisi.');
                showFormError(nameForm, 'Tulis nama dulu ya, biar TaskHub bisa menyapamu.');
                return;
            }

            localStorage.setItem(userNameKey, name);
            applyUserName(name);
            window.location.href = 'index.php?page=tasks';
        });
    }

    // Confirmation for delete
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(event) {
            if (!confirm('Apakah Anda yakin ingin menghapus tugas ini?')) {
                event.preventDefault();
            }
        });
    });

    function parseDateOnly(value) {
        const parts = String(value).split('-');
        if (parts.length !== 3) return null;
        const year = Number(parts[0]);
        const month = Number(parts[1]) - 1;
        const day = Number(parts[2]);
        if (!year || month < 0 || month > 11 || !day) return null;
        const dt = new Date(year, month, day);
        dt.setHours(0, 0, 0, 0);
        return dt;
    }

    function getDiffDays(from, to) {
        const ms = to.getTime() - from.getTime();
        return Math.ceil(ms / 86400000);
    }

    const today = new Date();
    today.setHours(0, 0, 0, 0);

    const taskItems = document.querySelectorAll('[data-deadline][data-status]');
    taskItems.forEach(item => {
        const status = item.getAttribute('data-status');
        if (status === 'selesai') return;

        const deadlineStr = item.getAttribute('data-deadline');
        const deadline = parseDateOnly(deadlineStr);
        if (!deadline) return;

        const diffDays = getDiffDays(today, deadline);
        const warningEl = item.querySelector('.deadline-warning');
        if (!warningEl) return;

        if (diffDays < 0) {
            item.classList.add('task-item--overdue');
            warningEl.hidden = false;
            warningEl.className = 'deadline-warning deadline-warning--overdue';
            warningEl.textContent = '⛔ Deadline Terlewat';
            return;
        }

        if (diffDays <= 3) {
            item.classList.add('task-item--due');
            warningEl.hidden = false;
            warningEl.className = 'deadline-warning deadline-warning--due';
            warningEl.textContent = diffDays === 0 ? '⚠ Deadline Hari Ini' : `⚠ Deadline Hampir Habis (${diffDays} hari lagi)`;
        }
    });

    const revealElements = Array.from(document.querySelectorAll('.app-header, .welcome-card, .section, .panel, .summary-card, .tip-card, .task-item, .footer-inner, .card, .empty-state'));
    if (revealElements.length) {
        revealElements.forEach((el, index) => {
            el.classList.add('reveal');
            el.style.setProperty('--reveal-delay', `${Math.min(index * 40, 240)}ms`);
        });

        const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (prefersReducedMotion || !('IntersectionObserver' in window)) {
            revealElements.forEach(el => el.classList.add('is-visible'));
            return;
        }

        const markVisible = (el) => {
            el.classList.add('is-visible');
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                markVisible(entry.target);
                observer.unobserve(entry.target);
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });

        revealElements.forEach((el) => {
            const rect = el.getBoundingClientRect();
            if (rect.top < window.innerHeight * 0.92) {
                markVisible(el);
                return;
            }
            observer.observe(el);
        });
    }
});
