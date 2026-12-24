// Payment Methods Configuration for Appan Pharmacy
// Nepal-specific payment methods only

// Single definition - no duplicates
const PAYMENT_METHOD_DEFINITIONS = [
    {
        id: 'cash',
        name: 'Cash',
        type: 'manual',
        enabled: true,
        required: true,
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
    document.querySelectorAll('[id^="pm_enabled_"]').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const methodId = this.id.replace('pm_enabled_', '');
            const gatewayFields = document.querySelector('.payment-method-row[data-id="' + methodId + '"] .pm-gateway-fields');
            const manualFields = document.querySelector('.payment-method-row[data-id="' + methodId + '"] .pm-manual-fields');
            const displayInput = document.getElementById('pm_display_' + methodId);
            if (gatewayFields) gatewayFields.style.display = this.checked ? 'block' : 'none';
            if (manualFields) manualFields.style.display = this.checked ? 'block' : 'none';
            if (displayInput) displayInput.disabled = !this.checked;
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
    let html = '';

    PAYMENT_METHOD_DEFINITIONS.forEach(def => {
        const savedConfig = saved[def.id] || {};
        const isEnabled = savedConfig.enabled !== undefined ? savedConfig.enabled : def.enabled;
        const displayName = savedConfig.displayName || def.displayName;
        const isRequired = def.required === true;

        html += '<div class="payment-method-row" data-id="' + escapeHtml(def.id) + '">';
        html += '  <div class="pm-header">';
        html += '    <label class="pm-checkbox-label">';
        html += '      <input type="checkbox" id="pm_enabled_' + escapeHtml(def.id) + '" name="pm_enabled_' + escapeHtml(def.id) + '"' + (isEnabled ? ' checked' : '') + (isRequired ? ' disabled' : '') + '>';
        html += '      <span class="pm-name">' + escapeHtml(def.name) + '</span>';
        html += '    </label>';
        html += '    <input type="text" id="pm_display_' + escapeHtml(def.id) + '" name="pm_display_' + escapeHtml(def.id) + '" value="' + escapeHtml(displayName) + '" placeholder="Display name" class="pm-display-input"' + (isRequired ? ' readonly' : '') + '>';
        if (isRequired) {
            html += '    <span class="pm-badge required">Required</span>';
        }
        html += '  </div>';

        if (def.type === 'gateway' && def.fields && def.fields.length > 0) {
            html += '  <div class="pm-gateway-fields" style="display: ' + (isEnabled ? 'block' : 'none') + ';">';
            def.fields.forEach(field => {
                const fieldId = 'pm_' + def.id + '_' + field.key;
                const isSensitive = field.sensitive === true;
                if (field.type === 'checkbox') {
                    html += '<label class="pm-field-checkbox"><input type="checkbox" id="' + escapeHtml(fieldId) + '" name="' + escapeHtml(fieldId) + '"><span>' + escapeHtml(field.label) + '</span></label>';
                } else if (field.type === 'number') {
                    html += '<div class="pm-field"><label for="' + escapeHtml(fieldId) + '">' + escapeHtml(field.label) + '</label><input type="number" id="' + escapeHtml(fieldId) + '" name="' + escapeHtml(fieldId) + '" min="' + (field.min || '') + '" max="' + (field.max || '') + '" placeholder="' + escapeHtml(field.placeholder || '') + '" class="pm-field-input"></div>';
                } else {
                    html += '<div class="pm-field"><label for="' + escapeHtml(fieldId) + '">' + escapeHtml(field.label) + '</label><div class="pm-password-wrapper"><input type="' + (isSensitive ? 'password' : 'text') + '" id="' + escapeHtml(fieldId) + '" name="' + escapeHtml(fieldId) + '" placeholder="' + escapeHtml(field.placeholder || '') + '" class="pm-field-input" autocomplete="off" data-sensitive="' + (isSensitive ? '1' : '0') + '">';
                    if (isSensitive) {
                        html += '<button type="button" class="pm-toggle-visibility" onclick="togglePasswordVisibility(this)">👁</button><input type="hidden" name="' + escapeHtml(fieldId) + '_has_value" value="0">';
                    }
                    html += '</div></div>';
                }
            });
            html += '  </div>';
        }

        if (def.type === 'manual' && def.fields && def.fields.length > 0) {
            html += '  <div class="pm-manual-fields" style="display: ' + (isEnabled ? 'block' : 'none') + ';">';
            def.fields.forEach(field => {
                const fieldId = 'pm_' + def.id + '_' + field.key;
                if (field.type === 'number') {
                    html += '<div class="pm-field"><label for="' + escapeHtml(fieldId) + '">' + escapeHtml(field.label) + '</label><input type="number" id="' + escapeHtml(fieldId) + '" name="' + escapeHtml(fieldId) + '" placeholder="' + escapeHtml(field.placeholder || '') + '" class="pm-field-input"></div>';
                }
            });
            html += '  </div>';
        }

        html += '</div>';
    });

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
    if (!hiddenField || !hiddenField.value) return {};
    try {
        return JSON.parse(hiddenField.value);
    } catch (e) {
        console.error('Failed to parse saved payment methods:', e);
        return {};
    }
}

// Utility: Update hidden JSON field with current form state
function updateHiddenField() {
    const hiddenField = document.getElementById('payment_methods_json');
    if (!hiddenField) return;
    const config = {};
    PAYMENT_METHOD_DEFINITIONS.forEach(def => {
        const enabledEl = document.getElementById('pm_enabled_' + def.id);
        const displayNameEl = document.getElementById('pm_display_' + def.id);
        if (enabledEl || displayNameEl) {
            config[def.id] = {
                enabled: enabledEl ? enabledEl.checked : def.enabled,
                displayName: displayNameEl ? displayNameEl.value.trim() : def.displayName
            };
        }
    });
    hiddenField.value = JSON.stringify(config);
}
