document.getElementById('openAccount').onclick = function() {
  document.getElementById('accountPopup').classList.add('active');
};
document.getElementById('accountPopup').onclick = function(e) {
  if (e.target === this) this.classList.remove('active');
};