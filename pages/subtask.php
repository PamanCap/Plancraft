<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>PlanCraft - Add Task</title>
    <link rel="stylesheet" href="../css/subtask.css">
    <link rel="stylesheet" href="../css/sidebarrrr.css">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/pixel-icon/iconfont.css">
    <link rel="stylesheet" href="add_task.css">
</head>

<body>
    <div class="container">

        <?php include 'sidebar.php' ?>

        <main class="main-content">
            <div class="breadcrumb">
                Home / My Workspace / Category One / <span class="breadcrumb-current">AshiapPP</span>
            </div>
            <div class="task-detail-title-row">
                <div class="task-detail-title">
                    AshiaPPP
                    <span class="edit clickable">
                        <i class="hn hn-edit-solid"></i>
                    </span>
                </div>
            </div>
            <div class="task-detail-meta-row">
                <span class="task-detail-date">11th OF May 2025</span>
                <button class="task-detail-badge urgent">URGENT</button>
            </div>
            <div class="task-detail-desc">
                LOREM IPSUM DOLOR SIT AMET, CONSECTETUR ADIPISCING ELIT, SED DO EIUSMOD TEMPOR INCIDIDUNT UT
                LABORE ET DOLORE MAGNA ALIQUA. UT ENIM AD MINIM VENIAM, QUIS NOSTRUD EXERCITATION ULLAMCO
                LABORIS NISI UT ALIQUIP EX EA COMMODO CONSEQUAT. DUIS AUTE IRURE DOLOR IN REPREHENDERIT IN
                VOLUPTATE VELIT ESSE CILLUM DOLORE EU FUGIAT NULLA PARIATUR. EXCEPTEUR SINT OCCAECAT
                CUPIDATAT NON PROIDENT, SUNT IN CULPA QUI OFFICIA DESERUNT MOLLIT ANIM ID EST LABORUM
            </div>
            <!-- Task baru yang ditambahkan -->
            <div class="added-task-list">
                <div class="added-task-item">
                    <span class="added-task-bullet">&#8226;</span>
                    <span class="added-task-desc">
                        LOREM IPSUM DOLOR SIT AMET, CONSECTETUR ADIPISCING ELIT, SED DO EIUSMOD TEMPOR INCIDIDUNT UT
                        LABORE ET DOLORE MAGNA ALIQUA.
                    </span>
                </div>
            </div>
            <div class="task-detail-action-row clickable" tabindex="0" role="button">
                <span class="action-icon">
                    <i class="hn hn-paperclip-solid"></i>
                </span>
                <span class="action-label">Add File Attachment</span>
            </div>
            <div class="task-detail-action-row clickable" tabindex="0" role="button">
                <span class="action-icon">
                    <i class="hn hn-plus-solid"></i>
                </span>
                <span class="action-label">Add Subtask</span>
            </div>
        </main>
    </div>
</body>

</html>