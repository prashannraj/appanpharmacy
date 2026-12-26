// Payment Methods Configuration for Appan Pharmacy
// Nepal-specific payment methods only

// Single definition - no duplicates
const PAYMENT_METHOD_DEFINITIONS = [
    {
        id: 'cash',
        name: 'Cash',
        type: 'manual',
        enabled: true,
        required: false,
        displayName: 'Cash',
        fields: []
    },
    {
        id: 'fonepay',
        name: 'Fonepay QR',
        type: 'gateway',
        enabled: false,
        required: false,
        displayName: 'Fonepay QR',
        fields: [
            { key: 'merchant_id', label: 'Merchant ID', type: 'text', required: true, placeholder: 'Enter Fonepay Merchant ID' },
            { key: 'secret_key', label: 'Secret Key', type: 'password', required: true, placeholder: 'Enter Secret Key', sensitive: true },
            { key: 'api_endpoint', label: 'API Endpoint', type: 'text', required: false, placeholder: 'https://api.fonepay.com (optional)' },
            { key: 'sandbox', label: 'Sandbox Mode', type: 'checkbox', required: false }
        ]
    },
    {
        id: 'esewa',
        name: 'eSewa',
        type: 'gateway',
        enabled: false,
        required: false,
        displayName: 'eSewa',
        fields: [
            { key: 'merchant_id', label: 'Merchant ID', type: 'text', required: true, placeholder: 'Enter eSewa Merchant ID (e.g., EPAYTEST)' },
            { key: 'secret_key', label: 'Secret Key', type: 'password', required: true, placeholder: 'Enter Secret Key', sensitive: true },
            { key: 'sandbox', label: 'Sandbox Mode', type: 'checkbox', required: false }
        ]
    },
    {
        id: 'khalti',
        name: 'Khalti by IME',
        type: 'gateway',
        enabled: false,
        required: false,
        displayName: 'Khalti by IME',
        fields: [
            { key: 'public_key', label: 'Public Key', type: 'text', required: true, placeholder: 'Enter Khalti Public Key (test_public_key_...)' },
            { key: 'secret_key', label: 'Secret Key', type: 'password', required: true, placeholder: 'Enter Secret Key', sensitive: true },
            { key: 'sandbox', label: 'Sandbox Mode', type: 'checkbox', required: false }
        ]
    },
    {
        id: 'credit',
        name: 'Credit / Pay Later',
        type: 'manual',
        enabled: false,
        required: false,
        displayName: 'Credit / Pay Later',
        fields: [
            { key: 'terms', label: 'Credit Terms (days)', type: 'number', required: false, placeholder: 'e.g., 30', min: 1, max: 365 }
        ]
    }
];
function togglePasswordVisibility(btn) {
    const wrapper = btn.closest('.pm-password-wrapper');
    if (!wrapper) return;
    const input = wrapper.querySelector('input[type="password"], input[type="text"]');
    if (!input) return;
    if (input.type === 'password') {
        input.type = 'text';
        btn.textContent = '🙈';
    } else {
        input.type = 'password';
        btn.textContent = '👁';
    }
}

function attachEventListeners() {
    const form = document.getElementById('paymentMethodsForm');
    if (form) form.addEventListener('submit', updateHiddenField);

    document.querySelectorAll('[id^="pm_enabled_"]').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const methodId = this.id.replace('pm_enabled_', '');
            const gatewayFields = document.querySelector('.payment-method-row[data-id="' + methodId + '"] .pm-gateway-fields');
            const manualFields = document.querySelector('.payment-method-row[data-id="' + methodId + '"] .pm-manual-fields');
            if (gatewayFields) gatewayFields.style.display = this.checked ? 'block' : 'none';
            if (manualFields) manualFields.style.display = this.checked ? 'block' : 'none';
            const status = document.getElementById('pm_status_' + methodId);
            if (status) {
                status.textContent = this.checked ? 'Enabled' : 'Disabled';
                status.classList.toggle('is-on', this.checked);
                status.classList.toggle('is-off', !this.checked);
            }
            updateHiddenField();
        });
    });

    document.querySelectorAll('[id^="pm_display_"]').forEach(input => {
        input.addEventListener('input', updateHiddenField);
    });

    document.querySelectorAll('.pm-field-input[data-sensitive="1"]').forEach(input => {
        input.addEventListener('input', function() {
            const hiddenFlag = this.form.querySelector('input[name="' + this.name + '_has_value"]');
            if (hiddenFlag) {
                hiddenFlag.value = this.value.length > 0 ? '1' : '0';
            }
        });
    });
}

document.addEventListener('DOMContentLoaded', renderPaymentMethods);
window.togglePasswordVisibility = togglePasswordVisibility;
function renderPaymentMethods() {
    const container = document.getElementById('paymentMethodsContainer');
    if (!container) return;

    const saved = getSavedPaymentMethods();
    const descriptions = {
        cash: 'Record an in-person cash payment.',
        fonepay: 'Record a Fonepay QR payment reference.',
        esewa: 'Record an eSewa transaction reference.',
        khalti: 'Record a Khalti transaction reference.',
        credit: 'Record a customer balance to be paid later.'
    };
    const renderMethod = def => {
        const savedConfig = saved.find(method => method.id === def.id) || {};
        const savedCredentials = savedConfig.credentials || {};
        const isEnabled = savedConfig.enabled !== undefined ? savedConfig.enabled : def.enabled;
        const displayName = savedConfig.display_name || def.displayName;
        let html = '<div class="pm-card payment-method-row" data-id="' + escapeHtml(def.id) + '">';
        html += '<div class="pm-card-top"><div><div class="pm-card-name">' + escapeHtml(def.name) + '</div><div class="pm-card-desc">' + escapeHtml(descriptions[def.id]) + '</div></div>';
        html += '<span class="pm-card-status ' + (isEnabled ? 'is-on' : 'is-off') + '" id="pm_status_' + escapeHtml(def.id) + '">' + (isEnabled ? 'Enabled' : 'Disabled') + '</span></div>';
        html += '<label class="pm-enable-control"><input type="checkbox" id="pm_enabled_' + escapeHtml(def.id) + '" name="pm_enabled_' + escapeHtml(def.id) + '"' + (isEnabled ? ' checked' : '') + '><span>Enable in POS</span></label>';
        html += '<div class="pm-display-wrap"><label class="form-label" for="pm_display_' + escapeHtml(def.id) + '">POS display name</label><input type="text" id="pm_display_' + escapeHtml(def.id) + '" name="pm_display_' + escapeHtml(def.id) + '" value="' + escapeHtml(displayName) + '" placeholder="Display name" class="form-control pm-display-input"></div>';

        if (def.type === 'gateway' && def.fields && def.fields.length > 0) {
            html += '<div class="pm-gateway-fields" style="display: ' + (isEnabled ? 'block' : 'none') + ';"><div class="pm-fields-label">Gateway details</div>';
            def.fields.forEach(field => {
                const fieldId = 'pm_' + def.id + '_' + field.key;
                const isSensitive = field.sensitive === true;
                if (field.type === 'checkbox') {
                    html += '<label class="pm-field-checkbox"><input type="checkbox" id="' + escapeHtml(fieldId) + '" name="' + escapeHtml(fieldId) + '"' + (savedCredentials[field.key] ? ' checked' : '') + '><span>' + escapeHtml(field.label) + '</span></label>';
                } else if (field.type === 'number') {
                    html += '<div class="pm-field"><label for="' + escapeHtml(fieldId) + '">' + escapeHtml(field.label) + '</label><input type="number" id="' + escapeHtml(fieldId) + '" name="' + escapeHtml(fieldId) + '" min="' + (field.min || '') + '" max="' + (field.max || '') + '" value="' + escapeHtml(savedCredentials[field.key] || '') + '" placeholder="' + escapeHtml(field.placeholder || '') + '" class="pm-field-input"></div>';
                } else {
                    const fieldValue = isSensitive ? '' : (savedCredentials[field.key] || '');
                    html += '<div class="pm-field"><label for="' + escapeHtml(fieldId) + '">' + escapeHtml(field.label) + '</label><div class="pm-password-wrapper"><input type="' + (isSensitive ? 'password' : 'text') + '" id="' + escapeHtml(fieldId) + '" name="' + escapeHtml(fieldId) + '" value="' + escapeHtml(fieldValue) + '" placeholder="' + escapeHtml(field.placeholder || '') + '" class="pm-field-input" autocomplete="off" data-sensitive="' + (isSensitive ? '1' : '0') + '">';
                    if (isSensitive) {
                        html += '<button type="button" class="pm-toggle-visibility" onclick="togglePasswordVisibility(this)">👁</button><input type="hidden" name="' + escapeHtml(fieldId) + '_has_value" value="0">';
                    }
                    html += '</div></div>';
                }
            });
            html += '  </div>';
        }

        if (def.type === 'manual' && def.fields && def.fields.length > 0) {
            html += '<div class="pm-manual-fields" style="display: ' + (isEnabled ? 'block' : 'none') + ';"><div class="pm-fields-label">Payment details</div>';
            def.fields.forEach(field => {
                const fieldId = 'pm_' + def.id + '_' + field.key;
                if (field.type === 'number') {
                    html += '<div class="pm-field"><label for="' + escapeHtml(fieldId) + '">' + escapeHtml(field.label) + '</label><input type="number" id="' + escapeHtml(fieldId) + '" name="' + escapeHtml(fieldId) + '" value="' + escapeHtml(savedCredentials[field.key] || '') + '" placeholder="' + escapeHtml(field.placeholder || '') + '" class="pm-field-input"></div>';
                }
            });
            html += '  </div>';
        }

        return html + '</div>';
    };

    const manualMethods = PAYMENT_METHOD_DEFINITIONS.filter(def => def.type === 'manual');
    const gatewayMethods = PAYMENT_METHOD_DEFINITIONS.filter(def => def.type === 'gateway');
    let html = '<div class="pm-groups"><section><h3 class="pm-group-title">Manual payment methods</h3><div class="pm-group-cards">' + manualMethods.map(renderMethod).join('') + '</div></section>';
    html += '<section><h3 class="pm-group-title">Gateway payment methods</h3><div class="pm-group-cards">' + gatewayMethods.map(renderMethod).join('') + '</div></section></div>';

    container.innerHTML = html;
    attachEventListeners();
}

// Utility: Escape HTML to prevent XSS
function escapeHtml(text) {
    if (text === null || text === undefined) return '';
    return String(text)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

// Utility: Get saved payment methods from the hidden JSON field
function getSavedPaymentMethods() {
    const hiddenField = document.getElementById('payment_methods_json');
    if (!hiddenField || !hiddenField.value) return [];
    try {
        const saved = JSON.parse(hiddenField.value);
        if (Array.isArray(saved)) return saved;
        return Object.entries(saved).map(([id, config]) => ({ id, ...config, display_name: config.display_name || config.displayName, credentials: config.credentials || {} }));
    } catch (e) {
        console.error('Failed to parse saved payment methods:', e);
        return [];
    }
}

// Utility: Update hidden JSON field with current form state
function updateHiddenField() {
    const hiddenField = document.getElementById('payment_methods_json');
    if (!hiddenField) return;
    const saved = getSavedPaymentMethods();
    const config = PAYMENT_METHOD_DEFINITIONS.map(def => {
        const savedMethod = saved.find(method => method.id === def.id) || {};
        const credentials = { ...(savedMethod.credentials || {}) };
        def.fields.forEach(field => {
            const input = document.getElementById('pm_' + def.id + '_' + field.key);
            if (!input) return;
            if (field.type === 'checkbox') {
                credentials[field.key] = input.checked;
            } else if (input.value !== '') {
                credentials[field.key] = input.value;
            }
        });
        const enabledEl = document.getElementById('pm_enabled_' + def.id);
        const displayNameEl = document.getElementById('pm_display_' + def.id);
        return {
            id: def.id,
            name: def.name,
            type: def.type,
            enabled: enabledEl ? enabledEl.checked : def.enabled,
            display_name: displayNameEl ? displayNameEl.value.trim() : def.displayName,
            credentials
        };
    });
    hiddenField.value = JSON.stringify(config);
}
