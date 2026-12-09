/**
 * contact.js — Formulaire de contact AJAX avec validation
 */

'use strict';

(function () {

    // ============================================================
    // CONFIGURATION
    // ============================================================

    const RULES = {
        name:    { min: 2,   max: 100,  msg: 'Le nom doit contenir entre 2 et 100 caractères.' },
        email:   { type: 'email',       msg: 'Adresse e-mail invalide.' },
        subject: { min: 2,   max: 150,  msg: 'L\'objet doit contenir entre 2 et 150 caractères.' },
        message: { min: 10,  max: 2000, msg: 'Le message doit contenir entre 10 et 2000 caractères.' },
    };

    // ============================================================
    // UTILITAIRES
    // ============================================================

    function isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.trim());
    }

    function showError(fieldId, message) {
        const field = document.getElementById(fieldId);
        const error = document.getElementById(fieldId + '-error');
        if (field) {
            field.classList.add('error');
            field.setAttribute('aria-invalid', 'true');
        }
        if (error) {
            error.textContent = message;
            error.classList.add('visible');
        }
    }

    function clearError(fieldId) {
        const field = document.getElementById(fieldId);
        const error = document.getElementById(fieldId + '-error');
        if (field) {
            field.classList.remove('error');
            field.setAttribute('aria-invalid', 'false');
        }
        if (error) {
            error.textContent = '';
            error.classList.remove('visible');
        }
    }

    function clearAllErrors() {
        Object.keys(RULES).forEach(clearError);
    }

    function showFeedback(type, message, autoReply = null) {
        const fb = document.getElementById('formFeedback');
        if (!fb) return;

        fb.className = 'form-feedback form-feedback--' + type + ' visible';

        const icon = type === 'success'
            ? '<i class="fas fa-check-circle" aria-hidden="true"></i>'
            : '<i class="fas fa-exclamation-circle" aria-hidden="true"></i>';

        if (type === 'success' && autoReply) {
            fb.innerHTML = icon
                + '<div class="auto-reply-card">'
                + '<div class="auto-reply-card__title">' + escapeHtml(message) + '</div>'
                + '<p class="auto-reply-card__greeting">' + escapeHtml(autoReply.greeting || '') + '</p>'
                + '<p class="auto-reply-card__body">' + escapeHtml(autoReply.body || '') + '</p>'
                + '<p class="auto-reply-card__sig">' + escapeHtml(autoReply.signature || '') + '</p>'
                + '</div>';
            return;
        }

        fb.innerHTML = icon + '<span>' + escapeHtml(message) + '</span>';
    }

    function hideFeedback() {
        const fb = document.getElementById('formFeedback');
        if (!fb) return;
        fb.className = 'form-feedback';
        fb.innerHTML = '';
    }

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function setButtonLoading(btn, loading) {
        if (!btn) return;
        if (loading) {
            btn.classList.add('btn-loading');
            btn.disabled = true;
        } else {
            btn.classList.remove('btn-loading');
            btn.disabled = false;
        }
    }

    // ============================================================
    // VALIDATION CÔTÉ CLIENT
    // ============================================================

    function validateForm(form) {
        let valid = true;
        clearAllErrors();

        Object.entries(RULES).forEach(([fieldId, rule]) => {
            const field = document.getElementById(fieldId);
            if (!field) return;

            const value = field.value.trim();

            if (rule.type === 'email') {
                if (!isValidEmail(value)) {
                    showError(fieldId, rule.msg);
                    valid = false;
                }
            } else {
                if (value.length < rule.min || value.length > rule.max) {
                    showError(fieldId, rule.msg);
                    valid = false;
                }
            }
        });

        // Vérification consentement
        const consent = form.querySelector('#consent');
        if (consent && !consent.checked) {
            showFeedback('error', 'Veuillez accepter l\'utilisation de vos données pour continuer.');
            valid = false;
        }

        return valid;
    }

    // ============================================================
    // SOUMISSION AJAX
    // ============================================================

    function handleSubmit(e) {
        e.preventDefault();

        const form      = e.target;
        const submitBtn = document.getElementById('submitBtn');

        hideFeedback();

        if (!validateForm(form)) {
            // Scroll vers le premier champ en erreur
            const firstError = form.querySelector('.form-input.error, .form-textarea.error');
            if (firstError) {
                firstError.focus();
            }
            return;
        }

        setButtonLoading(submitBtn, true);

        const formData = new FormData(form);

        // Mise à jour du CSRF token depuis la variable globale
        if (window.APP && window.APP.csrfToken) {
            formData.set('_csrf_token', window.APP.csrfToken);
        }

        const actionUrl = new URL(form.action, window.location.href);
        const contactUrl = new URL(actionUrl.pathname + actionUrl.search, window.location.origin);

        const updateCsrfToken = token => {
            if (!window.APP) return;
            window.APP.csrfToken = token;
            const csrfInput = document.getElementById('csrfToken');
            if (csrfInput) csrfInput.value = token;
        };

        const sendForm = (retriedCsrf = false) => fetch(contactUrl, {
            method:  'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body:    formData,
        }).then(response => response.json().then(data => {
            if (response.status === 403 && data.new_token && !retriedCsrf) {
                updateCsrfToken(data.new_token);
                formData.set('_csrf_token', data.new_token);
                return sendForm(true);
            }
            return data;
        }));

        sendForm()
        .then(data => {
            setButtonLoading(submitBtn, false);

            if (data.new_token && window.APP) {
                updateCsrfToken(data.new_token);
            }

            if (data.success || data.logged_locally) {
                showFeedback(data.success ? 'success' : 'error', data.message || 'Une erreur est survenue.', data.auto_reply || null);

                if (data.success) {
                    form.reset();
                    const countEl = document.getElementById('messageCount');
                    if (countEl) {
                        countEl.textContent = '0 / 2000';
                        countEl.classList.remove('is-near-limit');
                    }
                }

                // Scroll vers le message de confirmation
                const fb = document.getElementById('formFeedback');
                if (fb) fb.scrollIntoView({ behavior: 'smooth', block: 'nearest' });

            } else {
                // Afficher les erreurs de validation serveur
                if (data.errors) {
                    Object.entries(data.errors).forEach(([field, msg]) => {
                        showError(field, msg);
                    });
                    // Focus sur le premier champ en erreur
                    const first = Object.keys(data.errors)[0];
                    const firstField = document.getElementById(first);
                    if (firstField) firstField.focus();
                }
                showFeedback('error', data.message || 'Une erreur est survenue. Veuillez réessayer.');
            }
        })
        .catch(err => {
            setButtonLoading(submitBtn, false);
            showFeedback('error', 'Connexion impossible. Vérifiez votre connexion internet et réessayez.');
            console.error('[Contact] Erreur réseau:', err);
        });
    }

    // ============================================================
    // VALIDATION EN TEMPS RÉEL (blur)
    // ============================================================

    function setupRealTimeValidation() {
        Object.keys(RULES).forEach(fieldId => {
            const field = document.getElementById(fieldId);
            if (!field) return;

            field.addEventListener('blur', () => {
                const rule  = RULES[fieldId];
                const value = field.value.trim();

                if (!value) { clearError(fieldId); return; }

                if (rule.type === 'email') {
                    if (!isValidEmail(value)) showError(fieldId, rule.msg);
                    else clearError(fieldId);
                } else {
                    if (value.length < rule.min || value.length > rule.max) showError(fieldId, rule.msg);
                    else clearError(fieldId);
                }
            });

            field.addEventListener('input', () => {
                if (field.classList.contains('error')) {
                    const rule  = RULES[fieldId];
                    const value = field.value.trim();
                    if (rule.type === 'email') {
                        if (isValidEmail(value)) clearError(fieldId);
                    } else {
                        if (value.length >= rule.min) clearError(fieldId);
                    }
                }
            });
        });
    }

    // ============================================================
    // INITIALISATION
    // ============================================================

    function setupCharCounter() {
        const msg   = document.getElementById('message');
        const count = document.getElementById('messageCount');
        if (!msg || !count) return;

        const update = () => {
            const len = msg.value.length;
            count.textContent = `${len} / 2000`;
            count.classList.toggle('is-near-limit', len >= 1800);
        };
        msg.addEventListener('input', update);
        update();
    }

    function init() {
        const contactForm = document.getElementById('contactForm');
        if (!contactForm) return;

        contactForm.addEventListener('submit', handleSubmit);
        setupRealTimeValidation();
        setupCharCounter();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

})();
