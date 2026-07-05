<?php
// Header for both Student & Admin
?>
<header style="height:64px;background:#0b5394;color:#fff;display:flex;align-items:center;justify-content:space-between;padding:0 18px;box-shadow:0 2px 6px rgba(0,0,0,0.08);">

  <div style="display:flex;align-items:center;gap:12px;">
    <button id="toggleSidebar" style="background:none;border:none;color:#fff;font-weight:700;font-size:20px;cursor:pointer;">☰</button>
    <div style="font-size:18px;font-weight:700;">Student Clearance System</div>
  </div>

  <div style="display:flex;align-items:center;gap:14px;">

    <?php if(isset($_SESSION['admin_logged_in'])): ?>
      <div style="text-align:right;">
        <div style="font-weight:700;"><?php echo htmlspecialchars($_SESSION['admin_email']); ?></div>
        <div style="font-size:12px;opacity:.85;">Admin</div>
      </div>

    <?php elseif(isset($_SESSION['student_logged_in'])): ?>
      <div style="text-align:right;">
        <div style="font-weight:700;"><?php echo htmlspecialchars($_SESSION['student_name']); ?></div>
        <div style="font-size:12px;opacity:.85;">Student</div>
      </div>

    <?php endif; ?>

  </div>
</header>