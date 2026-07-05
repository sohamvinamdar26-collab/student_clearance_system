<?php
if (!isset($menu_items)) $menu_items = [];
?>

<aside id="leftSidebar" style="width:250px;background:#002f6c;color:#fff;min-height:calc(100vh - 64px);padding:18px;box-sizing:border-box;position:fixed;top:64px;left:0;overflow:auto;">

  <div style="font-size:14px;opacity:.9;margin-bottom:12px;">Navigation</div>

  <?php foreach($menu_items as $m): 
      $label = htmlspecialchars(array_key_first($m));
      $url = htmlspecialchars(current($m));
  ?>
    <a href="<?php echo $url; ?>" style="display:block;padding:10px 12px;margin-bottom:6px;color:#fff;text-decoration:none;border-radius:6px;">
      <?php echo $label; ?>
    </a>
  <?php endforeach; ?>

  <div style="margin-top:18px;border-top:1px solid rgba(255,255,255,0.06);padding-top:12px;">

    <!-- Support -->
    <a href="#" onclick="document.getElementById('helpModal').style.display='block';return false;" 
       style="display:block;padding:8px 12px;color:#fff;text-decoration:none;border-radius:6px;">
       🆘 Support
    </a>

    <!-- ✅ FIXED LOGOUT -->
    <?php if(isset($_SESSION['admin_logged_in'])): ?>
        <a href="admin_logout.php" style="display:block;padding:8px 12px;color:#fff;text-decoration:none;border-radius:6px;margin-top:8px;background:#b30000;">
            Logout (Admin)
        </a>
    <?php elseif(isset($_SESSION['student_logged_in'])): ?>
        <a href="student_logout.php" style="display:block;padding:8px 12px;color:#fff;text-decoration:none;border-radius:6px;margin-top:8px;background:#b30000;">
            Logout (Student)
        </a>
    <?php endif; ?>

  </div>
</aside>

<!-- Support Modal -->
<div id="helpModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);align-items:center;justify-content:center;">
  <div style="background:#fff;padding:18px;border-radius:8px;width:90%;max-width:480px;">
    <h3 style="margin:0 0 8px 0;">Support / Raise Query</h3>

    <form action="student_support_submit.php" method="post">
      <input name="name" placeholder="Your name" required style="width:100%;padding:8px;margin-bottom:8px;">
      <input name="email" placeholder="Your email" required style="width:100%;padding:8px;margin-bottom:8px;">
      <textarea name="message" placeholder="Issue..." required style="width:100%;padding:8px;margin-bottom:8px;"></textarea>

      <div style="display:flex;gap:8px;justify-content:flex-end;">
        <button type="button" onclick="document.getElementById('helpModal').style.display='none';" style="padding:8px 12px;">Cancel</button>
        <button type="submit" style="padding:8px 12px;background:#0b5394;color:#fff;border:none;border-radius:6px;">Send</button>
      </div>
    </form>

  </div>
</div>

