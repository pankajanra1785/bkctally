<?php ?>
<div class="page-actions">
  <div>
    <h1 class="page-title">Inventory Upload</h1>
    <div class="breadcrumb">Home / Inventory Upload</div>
  </div>
</div>
<div class="panel">
  <p>Upload the CarDekho-style inventory template (<code>.xls</code> / <code>.xlsx</code> / <code>.csv</code>). Header row must include <strong>Start Date</strong>, <strong>Reg No</strong>, <strong>Image Identifier</strong>, etc. (sheet <em>my work</em>).</p>
  <p class="alert alert-info">Native Excel reader — no CSV conversion or Python required.</p>
  <form method="post" enctype="multipart/form-data" class="form-grid form-grid-3">
    <?= csrf_field() ?>
    <div class="form-group">
      <label>Attach to Auction (optional)</label>
      <select class="form-control" name="auction_id">
        <option value="">Unassigned</option>
        <?php foreach ($auctions as $a): ?>
          <option value="<?= (int)$a['id'] ?>"><?= e($a['auction_name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group">
      <label>File</label>
      <input class="form-control" type="file" name="file" accept=".xls,.xlsx,.csv,.txt" required>
    </div>
    <div class="form-group">
      <label>&nbsp;</label>
      <button class="btn btn-orange" type="submit">Upload &amp; Import</button>
    </div>
  </form>
  <?php if ($result): ?>
    <div class="mt-16">
      <p>New: <strong><?= (int)$result['imported'] ?></strong> · Updated: <strong><?= (int)($result['updated'] ?? 0) ?></strong></p>
      <?php if (!empty($result['errors'])): ?>
        <ul><?php foreach ($result['errors'] as $err): ?><li class="text-red"><?= e($err) ?></li><?php endforeach; ?></ul>
      <?php endif; ?>
      <?php if (!empty($_POST['auction_id'])): ?>
        <p><a class="btn btn-orange" href="index.php?page=auction_edit&id=<?= (int)$_POST['auction_id'] ?>&tab=inventory">Open ADD INVENTORY (preview + images)</a></p>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</div>
