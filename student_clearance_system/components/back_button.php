<?php
// expects $back_to variable set to target URL
if (!isset($back_to)) $back_to = 'javascript:history.back()';
?>
<a href="<?php echo htmlspecialchars($back_to); ?>" style="display:inline-block;padding:8px 14px;background:#007bff;color:#fff;border-radius:6px;text-decoration:none;margin-bottom:12px;">← Back</a>
