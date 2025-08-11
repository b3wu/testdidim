
const DM_KEY = 'didim_delivery_method'; // 'pickup' | 'delivery'
function setMethod(val) {
  localStorage.setItem(DM_KEY, val);
  document.dispatchEvent(new CustomEvent('delivery:changed', { detail: val }));
}
function getMethod() {
  const v = localStorage.getItem(DM_KEY);
  return v === 'delivery' ? 'delivery' : 'pickup';
}
function applyToUI() {
  const val = getMethod();
  document.querySelectorAll('input[name="deliveryMethod"]').forEach(r => r.checked = (r.value===val));
  const sel = document.getElementById('deliveryMethod'); if (sel) sel.value = val;
  const cb = document.getElementById('pickup'); if (cb) cb.checked = (val==='pickup');
  const addr = document.getElementById('addr'); if (addr) addr.style.display = (val==='pickup' ? 'none':'block');
  if(typeof window.renderOrder==='function') window.renderOrder();
}
function wireControls() {
  document.querySelectorAll('input[name="deliveryMethod"]').forEach(r => r.addEventListener('change', e => setMethod(e.target.value)));
  const sel = document.getElementById('deliveryMethod'); if(sel) sel.addEventListener('change', e => setMethod(e.target.value));
  const cb = document.getElementById('pickup'); if(cb) cb.addEventListener('change', e => setMethod(e.target.checked?'pickup':'delivery'));
}
document.addEventListener('DOMContentLoaded', () => {
  if(!localStorage.getItem(DM_KEY)) localStorage.setItem(DM_KEY, 'pickup');
  wireControls(); applyToUI();
});
window.DeliverySync = { getMethod, setMethod, applyToUI };
