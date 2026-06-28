function showAddTaskPopup() {
  document.getElementById('addTaskPopup').style.display = 'flex';
}
function hideAddTaskPopup() {
  document.getElementById('addTaskPopup').style.display = 'none';
}
document.addEventListener('DOMContentLoaded', function() {
  var cancelBtn = document.getElementById('cancelAddTaskBtn');
  if (cancelBtn) {
    cancelBtn.onclick = hideAddTaskPopup;
  }
  document.addEventListener('mousedown', function(e) {
    var popup = document.querySelector('.add-task-popup');
    var overlay = document.getElementById('addTaskPopup');
    if (overlay && overlay.style.display === 'flex' && !popup.contains(e.target) && e.target !== overlay) {
      hideAddTaskPopup();
    }
  });
});