<div id="workspacePopupOverlay" class="popup-overlay-workspace" style="display:none;">
    <div class="popup-content-workspace">
        <h2>New Workspace</h2>
        <label>Icon Workspace</label>
        <div class="icon-dropdown-category">
            <div class="dropdown-trigger" id="categoryIconDropdown">
                <img src="../assets/images/select_icon.png" class="dropdown-btn-bg">
                <div id="selectedIcon"></div>
            </div>
            <div class="icon-grid-wrapper" id="categoryIconGridWrapper">
                <img src="../assets/images/bg_selecticon.png" class="dropdown-grid-bg">
                <div class="icon-grid" id="selectedCategoryIcon">
                    <i class="hn hn-giphy"></i>
                    <i class="hn hn-bars-solid"></i>
                    <i class="hn hn-users-solid"></i>
                    <i class="hn hn-wallet-solid"></i>
                    <i class="hn hn-retro-camera-solid"></i>
                    <i class="hn hn-lock-solid"></i>
                    <i class="hn hn-exclamation-triangle-solid"></i>
                    <i class="hn hn-check-box-solid"></i>
                    <i class="hn hn-bell-solid"></i>
                    <i class="hn hn-calender-solid"></i>
                </div>
            </div>
        </div>
        <label>Workspace Name</label>
        <input type="text" maxlength="100" id="workspaceName" />
        <img src="../assets/images/workspacename.png" alt="">
        <label>Workspace Members</label>
        <div class="member-row">
            <input type="text" value=""/>
            <select>
                <option>Owner</option>
                <option>Admin</option>
                <option>Member</option>
            </select>
        </div>
        <button id="addMemberBtn" type="button" class="add-member-btn">+ Add Member</button>
        <div class="popup-actions">
            <button id="addWorkspaceBtn" class="add-btn">Add</button>
            <button id="cancelWorkspaceBtn" class="cancel-btn">Cancel</button>
        </div>
    </div>
</div>