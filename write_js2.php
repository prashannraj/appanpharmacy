<?php
$js = '
function renderPaymentMethods() {
  const container = document.getElementById(\'paymentMethodsContainer\');
  const jsonInput = document.getElementById(\'payment_methods_json\');
  let savedMethods = [];
  try { savedMethods = JSON.parse(jsonInput.value || \'[]\'); } catch (e) { savedMethods = []; }
  const savedMap = {}; savedMethods.forEach(m => savedMap[m.id] = m);
  let html = \'<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:12px">\';
  PAYMENT_METHOD_DEFINITIONS.forEach(def => {
    const saved = savedMap[def.id] || {};
    const enabled = saved.enabled ? \'checked\' : \'\';
    const displayName = saved.display_name || def.name;
    const credentials = saved.credentials || def.credentials || {};
    const isGateway = def.type === \'gateway\';
    html += \'<div class="card" style="border:1px solid var(--g3)" data-method-id="\'+def.id+\'">\';
    html += \'  <div class="card-hdr" style="padding:10px 12px;background:var(--g1);border-bottom:1px solid var(--g3)">\';
    html += \'    <div style="display:flex;align-items:center;gap:8px">\';
    html += \'      <span style="font-size:1.2rem">\'+def.icon+\'</span>\';
    html += \'      <div class="flex-1"><strong>\'+def.name+\'</strong><br><span style="font-size:.7rem;color:var(--g5)">\'+def.description+\'</span></div>\';
    html += \'      <label class="toggle" style="margin-left:auto"><input type="checkbox" name="pm_enabled_\'+def.id+\'" \'+enabled+\' onchange="updatePaymentMethod(\'\'+def.id+\'\')"><span class="slider"></span></label>\';
    html += \'    </div></div>\';
    html += \'  <div class="card-body" style="padding:12px">\';
    html += \'    <div class="form-group" style="margin-bottom:8px"><label class="form-label" style="font-size:.75rem">Display Name</label><input class="form-control" type="text" name="pm_name_\'+def.id+\'" value="\'+displayName+\'" placeholder="\'+def.name+\'" onchange="updatePaymentMethod(\'\'+def.id+\'\')" style="font-size:.82rem"></div>\';
    if (isGateway) {
      html += \'    <div class="form-group" style="margin-bottom:8px"><label class="form-label" style="font-size:.75rem">Mode</label><select class="form-control" name="pm_sandbox_\'+def.id+\'" onchange="updatePaymentMethod(\'\'+def.id+\'\')" style="font-size:.82rem"><option value="true" \'+(credentials.sandbox !== false ? \'selected\':\'\')+\'>Sandbox / Test</option><option value="false" \'+(credentials.sandbox === false ? \'selected\':\'\')+\'>Production</option></select></div>\';
    }
    Object.keys(credentials).forEach(key => {
      const value = credentials[key] || \'\';
      const isSecret = [\'secret_key\', \'private_key\', \'merchant_secret\', \'api_secret\', \'app_secret\'].includes(key);
      const displayValue = isSecret && value && value.startsWith(\'ENC:\') ? \'••••••••\' : value;
      const label = key.replace(/_/g, \' \').replace(/\\b\\w/g, l => l.toUpperCase());
      html += \'    <div class="form-group" style="margin-bottom:8px"><label class="form-label" style="font-size:.75rem">\'+label+\' <span class="req">*</span></label>\';
      if (isSecret) {
        html += \'      <div style="position:relative"><input class="form-control" type="password" name="pm_cred_\'+def.id+\'_\'+key+\'" value="\'+displayValue+\'" placeholder="Leave blank to keep existing" autocomplete="off" onchange="updatePaymentMethod(\'\'+def.id+\'\')" style="font-size:.82rem"><input type="hidden" name="pm_cred_\'+def.id+\'_\'+key+\'_encrypted" value="\'+(value || \'\')+\'"></div>\';
        if (value && value.startsWith(\'ENC:\')) html += \'      <div class="form-hint" style="font-size:.7rem;margin-top:2px">Encrypted — leave blank to keep current value</div>\';
      } else {
        html += \'      <input class="form-control" type="text" name="pm_cred_\'+def.id+\'_\'+key+\'" value="\'+displayValue+\'" placeholder="Enter \'+label.toLowerCase()+\'" onchange="updatePaymentMethod(\'\'+def.id+\'\')" style="font-size:.82rem">\';
      }
      html += \'    </div>\';
    });
    html += \'  </div></div>\';
  });
  html += \'</div>\';
  container.innerHTML = html;
  updatePaymentMethodsJSON();
}

function updatePaymentMethod(methodId) { updatePaymentMethodsJSON(); }

function updatePaymentMethodsJSON() {
  const methods = [];
  PAYMENT_METHOD_DEFINITIONS.forEach(def => {
    const enabled = document.querySelector(\'input[name="pm_enabled_\'+def.id+\'"]\')?.checked || false;
    const displayName = document.querySelector(\'input[name="pm_name_\'+def.id+\'"]\')?.value || def.name;
    const sandbox = document.querySelector(\'select[name="pm_sandbox_\'+def.id+\'"]\')?.value === \'true\';
    const credentials = {};
    if (def.credentials) {
      Object.keys(def.credentials).forEach(key => {
        const credEl = document.querySelector(\'input[name="pm_cred_\'+def.id+\'_\'+key+\'"]\');
        const encryptedEl = document.querySelector(\'input[name="pm_cred_\'+def.id+\'_\'+key+\'_encrypted"]\');
        let value = credEl?.value || \'\';
        const isSecret = [\'secret_key\', \'private_key\', \'merchant_secret\', \'api_secret\', \'app_secret\'].includes(key);
        if (isSecret && value === \'••••••••\' && encryptedEl) value = encryptedEl.value;
        credentials[key] = value;
      });
      if (sandbox !== undefined) credentials.sandbox = sandbox;
    }
    methods.push({id: def.id, name: def.name, type: def.type, enabled: enabled, display_name: displayName, credentials: credentials});
  });
  document.getElementById(\'payment_methods_json\').value = JSON.stringify(methods);
}

document.addEventListener(\'DOMContentLoaded\', function() { renderPaymentMethods(); });';
file_put_contents('d:/xampp/htdocs/appanpharmacy/public/admin/payment_methods.js', file_get_contents('d:/xampp/htdocs/appanpharmacy/public/admin/payment_methods.js') . $js, FILE_APPEND);
echo "Part 2 done\n";
