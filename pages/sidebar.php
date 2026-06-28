<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('../logic/koneksi.php');

$currentPage = basename($_SERVER['PHP_SELF']);
$id_user = $_SESSION['id_user'];

$stmtUser = $koneksi->prepare("SELECT username, profile_pic FROM user WHERE id_user = ?");
$stmtUser->bind_param("i", $id_user);
$stmtUser->execute();
$resUser = $stmtUser->get_result();
$userData = $resUser->fetch_assoc();
$username = $userData['username'] ?? 'User';
$profilePic = $userData['profile_pic'] ?? '../assets/images/ikon.png';

function sidebarItem($page, $iconClass, $label, $colorClass = '')
{
    global $currentPage;
    $isActive = $currentPage === $page;
    $link = $page;
    $colorBox = $colorClass ? "<span class='color-box {$colorClass}'></span>" : "";
    if ($isActive) {
        echo "
        <div class='active-arrow-row' style='margin-left:13px'>
            <img src='../assets/images/kiri.png' alt='arrow left' class='arrow-left' height='15' width='10' />
            <a href='{$link}' class='sidebar-item clickable active with-arrows'>
                <i class='hn {$iconClass}'></i>
                {$colorBox}
                <span>{$label}</span>
            </a>
            <img src='../assets/images/sebelah_bg.png' alt='arrow right' class='arrow-right' height='15' width='10' />
        </div>";
    } else {
        echo "
        <a href='{$link}' class='sidebar-item clickable'>
            <i class='hn {$iconClass}'></i>
            {$colorBox}
            <span>{$label}</span>
        </a>";
    }
}

$sql = "
    SELECT w.id_workspace, w.nama_workspace, 'personal' AS type
    FROM workspace w
    WHERE w.createdBy = ?
    UNION
    SELECT w.id_workspace, w.nama_workspace, 'shared' AS type
    FROM workspace w
    JOIN workspace_member wm ON wm.id_workspace = w.id_workspace
    WHERE wm.id_user = ? AND w.createdBy != ?
";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("iii", $id_user, $id_user, $id_user);
$stmt->execute();
$result = $stmt->get_result();

$personalWorkspace = null;
$sharedWorkspaces = [];

while ($row = $result->fetch_assoc()) {
    if ($row['type'] === 'personal') {
        $personalWorkspace = $row;
    } else {
        $sharedWorkspaces[] = $row;
    }
}
?>

<aside class="sidebar">
    <div class="profile dropdown">
        <div class="profilee">
            <div class="avatar" style="padding-right: 10px ;">
                <img src="../assets/images/ikon.png" alt="Profile" class="profile-pic">

                <!-- <img src="<?= htmlspecialchars($profilePic) ?>" alt="Profile" class="profile-pic"> -->
            </div>
            <span class="username"><?= htmlspecialchars($username) ?></span>
        </div>
        <span class="dropdown-icon" onclick="toggleProfileDropdown()">
            <i class="hn hn-angle-down"></i>
        </span>
        <div id="accountPopup" class="profile-popup-overlay" style="display:none; width:100px; height:100px;">
            <div class="profile-popup">
                <div class="profile-popup-header">
                    <img src="../assets/images/ikon.png" alt="ikon akun" class="ikon" />
                    <span class="username" style="font-size:12px;"><?= htmlspecialchars($username) ?></span>
                </div>
                <hr>
                <a href="profile.php" class="profile-popup-item">
                    <img src="../assets/images/setting.png" alt="Profile" />
                    <span style="font-size:9px;">Profile</span>
                </a>

                <a href="register.php" class="profile-popup-item">
                    <img src="../assets/images/user.png" alt="Add Account" />
                    <span style="font-size:9px;">Add Account</span>
                </a>

                <hr>
                <a href="../logic/logout.php" class="profile-popup-item logout">
                    <img src="../assets/images/logout.png" alt="logout" />
                    <span>LoG OuT</span>
                </a>
            </div>
        </div>
    </div>

    <div id="notifModal" class="modal hidden">
        <div class="modal-content">
            <div style="display: flex; align-items: center;">
                <i class="hn hn-bullhorn-solid" style="font-size: 20px; margin-top:-15px; margin-right:10px;"></i>
                <h2>DEADLINE ALERT!!</h2>
            </div>
            <ul id="notifList"></ul>
        </div>
    </div>

    <div class="sidebar-item clickable" id="openNotifBtn" style="margin-bottom:20px;">
        <i class="hn hn-bell"></i>
        <span>Notifications</span>
    </div>

    <div class="sidebar-item clickable" id="add-task" onclick="showAddTaskPopup()">
        <i class="hn hn-plus-solid"></i>
        <span>Add New Task</span>
    </div>

    <div class="sidebar-item clickable" id="openSearchBtn" onclick="handleOpenSearch()">
        <i class="hn hn-search"></i>
        <span>Search</span>
    </div>

    <nav class="sidebar-menu">
        <?php
        sidebarItem("today.php", "hn-exclaimation-solid", "Today");
        sidebarItem("upcoming.php", "hn-ellipses-vertical-solid", "Upcoming");
        sidebarItem("completed.php", "hn-check-box", "Completed");
        sidebarItem("./kalender/index.php", "hn-calender-solid", "Calendar");
        ?>
    </nav>

    <?php if ($personalWorkspace): ?>
        <div class="sidebar-section">
            <?php $colorClass = "color1"; ?>
            <div class="workspace-row" onclick="toggleSection('personal-cat', this)">
                <div class="sidebar-item clickable">
                    <span class="color-box <?= $colorClass ?>"></span>
                    <span><?= htmlspecialchars($personalWorkspace['nama_workspace']) ?></span>
                    <i class="hn hn-chevron-down-solid"></i>
                </div>
            </div>
            <div class="sidebar-sub" id="personal-cat" style="display: none;">
                <?php
                $stmtCat = $koneksi->prepare("SELECT id_kategori, nama_kategori FROM kategori WHERE id_workspace = ?");
                $stmtCat->bind_param("i", $personalWorkspace['id_workspace']);
                $stmtCat->execute();
                $catRes = $stmtCat->get_result();
                $colorIndex = 1;
                while ($cat = $catRes->fetch_assoc()):
                    $colorClass = "color" . $colorIndex++;
                ?>
                    <a href="category.php?id=<?= $cat['id_kategori'] ?>" class="sidebar-item clickable">
                        <span class="color-box <?= $colorClass ?>"></span>
                        <span><?= htmlspecialchars($cat['nama_kategori']) ?></span>
                    </a>
                <?php endwhile; ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if (!empty($sharedWorkspaces)): ?>
        <div class="sidebar-section">
            <div class="workspace-row" onclick="toggleSection('shared-cat', this)">
                <div class="sidebar-item clickable">
                    <i class="hn hn-users-solid"></i>
                    <span>Other Workspaces</span>
                    <i class="hn hn-chevron-down-solid"></i>
                </div>
            </div>
            <div class="sidebar-sub" id="shared-cat" style="display: none;">
                <?php
                $wsColorIndex = 1;
                foreach ($sharedWorkspaces as $index => $ws):
                    $colorClass = "color" . $wsColorIndex++;
                    $sectionId = "shared-cat-" . $index;
                ?>
                    <div class="workspace-row" onclick="toggleSection('<?= $sectionId ?>', this)">
                        <div class="sidebar-item clickable">
                            <span class="color-box <?= $colorClass ?>"></span>
                            <span><?= htmlspecialchars($ws['nama_workspace']) ?></span>
                            <i class="hn hn-chevron-down-solid"></i>
                        </div>
                    </div>
                    <div class="sidebar-sub" id="<?= $sectionId ?>" style="display: none;">
                        <?php
                        $stmtCat = $koneksi->prepare("SELECT id_kategori, nama_kategori FROM kategori WHERE id_workspace = ?");
                        $stmtCat->bind_param("i", $ws['id_workspace']);
                        $stmtCat->execute();
                        $catRes = $stmtCat->get_result();
                        while ($cat = $catRes->fetch_assoc()):
                        ?>
                            <a href="category.php?id=<?= $cat['id_kategori'] ?>" class="sidebar-item sidebar-subsub clickable">
                                <span class="color-box <?= $colorClass ?>"></span>
                                <span><?= htmlspecialchars($cat['nama_kategori']) ?></span>
                            </a>
                        <?php endwhile; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <a class="sidebar-item clickable" id="openCategoryPopupBtn">
        <i class="hn hn-plus-solid"></i>
        <span>Add New Category</span>
    </a>

    <a class="sidebar-item clickable" id="openWorkspacePopupBtn" style="margin-bottom:40px">
        <i class="hn hn-plus-solid"></i>
        <span>Add New Workspace</span>
    </a>
</aside>

<?php include 'add_task.php'; ?>
<?php include 'popup_profile.php'; ?>
<?php include 'search-popup.php'; ?>
<?php include 'add_category.php'; ?>
<?php include 'add_workspace.php'; ?>

<script>
    function toggleProfileDropdown() {
        const dropdown = document.getElementById("accountPopup");
        dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
    }

    function toggleSection(id, clickedRow) {
        const section = document.getElementById(id);
        const item = clickedRow.querySelector('.sidebar-item');
        if (section.style.display === "block") {
            section.style.display = "none";
            item.classList.remove("active");
        } else {
            section.style.display = "block";
            item.classList.add("active");
        }
    }
</script>

<script>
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
</script>

<script>
    document.getElementById('openAccount').onclick = function() {
        toggleProfileDropdown();
    };
    document.getElementById('accountPopup').onclick = function(e) {
        if (e.target === this) this.classList.remove('active');
    };
</script>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const popup = document.getElementById('searchPopup');
        const closeBtn = document.querySelector('.close');

        window.handleOpenSearch = function() {
            popup.style.display = 'flex';
        };

        if (closeBtn) {
            closeBtn.onclick = () => popup.style.display = 'none';
        }

        window.onclick = (e) => {
            if (e.target === popup) popup.style.display = 'none';
        };
    });
</script>

<script>
    const openBtn = document.getElementById('openCategoryPopupBtn');
    const popup = document.getElementById('addCategoryPopup');
    const iconDropdown = document.getElementById('categoryIconDropdown');
    const iconGridWrapper = document.getElementById('categoryIconGridWrapper');
    const selectedIcon = document.getElementById('selectedIcon');

    openBtn.addEventListener('click', () => {
        popup.style.display = 'flex';
    });
    document.getElementById('cancelCategoryBtn').onclick = function() {
        popup.style.display = 'none';
        iconGridWrapper.classList.remove('show');
    };
    iconDropdown.addEventListener('click', (e) => {
        e.stopPropagation();
        iconGridWrapper.classList.toggle('show');
    });
    document.querySelectorAll('#selectedCategoryIcon i').forEach(icon => {
        icon.addEventListener('click', (e) => {
            e.stopPropagation();
            selectedIcon.innerHTML = icon.outerHTML;
            iconGridWrapper.classList.remove('show');
        });
    });
    document.addEventListener('click', (e) => {
        if (!iconDropdown.contains(e.target)) {
            iconGridWrapper.classList.remove('show');
        }
    });
    popup.onclick = function(e) {
        if (e.target === this) this.style.display = 'none';
    };
</script>

<script>
    document.getElementById('openWorkspacePopupBtn').addEventListener('click', function(e) {
        e.preventDefault();
        document.getElementById('workspacePopupOverlay').style.display = 'flex';
    });
    document.getElementById('cancelWorkspaceBtn').onclick = function() {
        document.getElementById('workspacePopupOverlay').style.display = 'none';
    };
    document.getElementById('workspaceName').oninput = function() {
        document.getElementById('charCount').textContent = this.value.length;
    };
    document.getElementById('selectIconBtn').onclick = function() {
        var dropdown = document.getElementById('iconDropdown');
        dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
    };
    document.querySelectorAll('#iconDropdown .icon-option').forEach(function(el) {
        el.onclick = function() {
            document.getElementById('selectIconBtn').innerHTML = this.innerHTML + ' <span style="float:right;">&#9660;</span>';
            document.getElementById('iconDropdown').style.display = 'none';
        };
    });
    document.getElementById('workspacePopupOverlay').onclick = function(e) {
        if (e.target === this) this.style.display = 'none';
    };
</script>

<script>
    function closeModal() {
        document.getElementById('notifModal').classList.remove('show');
    }

    function openModal() {
        document.getElementById('notifModal').classList.add('show');
    }

    document.getElementById('notifModal').addEventListener('click', function(event) {
        if (event.target === this) {
            closeModal();
        }
    });
</script>

<script src="notifications.js"></script>