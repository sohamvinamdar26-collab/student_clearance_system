<?php
$search_action = $search_action ?? '#';
$search_placeholder = $search_placeholder ?? 'Search...';
?>
<form action="<?php echo htmlspecialchars($search_action); ?>" method="GET" class="sc-search-form" style="display:inline;">
  <input type="search" name="q" placeholder="<?php echo htmlspecialchars($search_placeholder); ?>" class="sc-search-input" />
  <button type="submit" class="sc-search-btn">🔍</button>
</form>

<style>
.sc-search-form{ display:flex; gap:6px; align-items:center; }
.sc-search-input{
  padding:8px 10px; border-radius:8px; border:1px solid #ddd; min-width:180px;
}
.sc-search-btn{
  padding:8px 10px; border-radius:8px; background:#0b74d6; color:#fff; border:none; cursor:pointer;
}
.sc-search-btn:hover{ background:#095bb0; }
</style>
