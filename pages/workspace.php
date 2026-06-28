<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>PlanCraft - Workspace</title>
    <link rel="stylesheet" href="../css/workspace.css">
    <link rel="stylesheet" href="../css/sidebarrr.css">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/pixel-icon/iconfont.css">
    <link rel="stylesheet" href="add_task.css">
</head>

<body>
    <div class="container">
        <?php include 'sidebar.php' ?>

        <main class="main-content">
            <div class="breadcrumb">
                Home / <span class="breadcrumb-current">My Workspace</span>
            </div>
            <div class="workspace-title">
                My Workspace
                <span class="edit clickable">
                    <i class="hn hn-edit-solid"></i>
                </span>
            </div>
            <div class="category-row clickable">
                <div class="category-name">Category One</div>
                <div class="category-user">
                    <span class="dot"></span> ZaniRawr
                </div>
            </div>
            <div class="category-row clickable">
                <div class="category-name">Category Two</div>
                <div class="category-user">
                    <span class="dot"></span> ZaniRawr
                </div>
            </div>
            <div class="add-category clickable">
                <i class="hn hn-plus-solid"></i>
                <span>Add New Category</span>
            </div>
        </main>
    </div>
    <?php include 'add_task.php'; ?>
</body>
<script>
    function showAddTaskPopup() {
        document.getElementById('addTaskPopup').style.display = 'flex';
    }
    function hideAddTaskPopup() {
        document.getElementById('addTaskPopup').style.display = 'none';
    }
    document.addEventListener('DOMContentLoaded', function () {
        var cancelBtn = document.getElementById('cancelAddTaskBtn');
        if (cancelBtn) {
            cancelBtn.onclick = hideAddTaskPopup;
        }
        document.addEventListener('mousedown', function (e) {
            var popup = document.querySelector('.add-task-popup');
            var overlay = document.getElementById('addTaskPopup');
            if (overlay && overlay.style.display === 'flex' && !popup.contains(e.target) && e.target !== overlay) {
                hideAddTaskPopup();
            }
        });
    });
</script>
</html>