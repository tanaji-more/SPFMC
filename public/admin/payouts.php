<?php
require_once '../../config/config.php';
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
startAdminSession();
requireAdmin();
$pageTitle = 'Payouts — Admin Panel';
include '../../includes/header.php';
$payouts = [
  ['RP001','Ramesh Patil','Standard','₹5,625','01 Apr 2024','Upcoming','9810001234'],
  ['SM002','Sunita Mehta','Standard','₹14,000','01 Apr 2024','Upcoming','9820005678'],
  ['PD004','Priya Desai','Premium','₹42,500','01 Apr 2024','Upcoming','9840004321'],
  ['AK003','Anil Kumar','Standard','₹3,125','01 Apr 2024','Upcoming','9830009876'],
];
$totalDue = 65250;
?>
<div class="admin-content" style="background:#0D1B2A;min-height:100vh;">


<div class="container" style="padding:36px 24px 60px;max-width:1400px;">
  <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin-bottom:32px;" class="compare-grid">
    <div style="background:var(--navy-card);border:1px solid rgba(201,168,76,0.12);border-radius:var(--radius);padding:22px;">
      <p style="font-size:11px;color:var(--white-dim);letter-spacing:0.06em;text-transform:uppercase;margin-bottom:8px;">April 2024 Total Due</p>
      <p style="font-family:'Playfair Display',serif;font-size:28px;font-weight:700;color:var(--gold);">₹<?= number_format($totalDue) ?></p>
    </div>
    <div style="background:var(--navy-card);border:1px solid rgba(201,168,76,0.12);border-radius:var(--radius);padding:22px;">
      <p style="font-size:11px;color:var(--white-dim);letter-spacing:0.06em;text-transform:uppercase;margin-bottom:8px;">Clients Due This Month</p>
      <p style="font-family:'Playfair Display',serif;font-size:28px;font-weight:700;color:var(--white);"><?= count($payouts) ?></p>
    </div>
    <div style="background:var(--navy-card);border:1px solid rgba(201,168,76,0.12);border-radius:var(--radius);padding:22px;">
      <p style="font-size:11px;color:var(--white-dim);letter-spacing:0.06em;text-transform:uppercase;margin-bottom:8px;">Paid This Month</p>
      <p style="font-family:'Playfair Display',serif;font-size:28px;font-weight:700;color:#2D9E6B;">₹0</p>
    </div>
  </div>

  <div style="background:var(--navy-card);border:1px solid rgba(201,168,76,0.12);border-radius:var(--radius-lg);padding:28px;" class="fade-up">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;flex-wrap:wrap;gap:12px;">
      <h3 style="font-size:16px;color:var(--gold);">April 2024 Payouts</h3>
      <div style="display:flex;gap:10px;">
        <select class="form-control" style="padding:8px 14px;font-size:13px;width:auto;">
          <option>April 2024</option><option>March 2024</option><option>February 2024</option>
        </select>
        <button class="btn btn-outline" style="padding:8px 16px;font-size:13px;">Export CSV</button>
      </div>
    </div>

    <div style="overflow-x:auto;">
      <table style="width:100%;border-collapse:collapse;font-size:13px;">
        <thead>
          <tr style="border-bottom:1px solid rgba(201,168,76,0.15);">
            <?php foreach(['Client ID','Name','Plan','Amount Due','Due Date','Status','WhatsApp','Action'] as $h): ?>
            <th style="text-align:left;padding:10px 14px;font-size:11px;font-weight:500;color:var(--gold);letter-spacing:0.06em;text-transform:uppercase;white-space:nowrap;"><?= $h ?></th>
            <?php endforeach; ?>
          </tr>
        </thead>
        <tbody>
          <?php foreach($payouts as $p): ?>
          <tr style="border-bottom:1px solid rgba(255,255,255,0.04);">
            <td style="padding:14px;color:var(--white-faint);font-family:monospace;"><?= $p[0] ?></td>
            <td style="padding:14px;font-weight:500;"><?= $p[1] ?></td>
            <td style="padding:14px;color:var(--white-dim);"><?= $p[2] ?></td>
            <td style="padding:14px;color:var(--gold);font-weight:600;"><?= $p[3] ?></td>
            <td style="padding:14px;color:var(--white-dim);"><?= $p[4] ?></td>
            <td style="padding:14px;"><span style="padding:3px 10px;border-radius:10px;background:rgba(201,168,76,0.12);color:var(--gold);font-size:11px;"><?= $p[5] ?></span></td>
            <td style="padding:14px;">
              <a href="https://wa.me/91<?= $p[6] ?>?text=Dear investor, your monthly interest of <?= $p[3] ?> is being processed today." target="_blank" style="font-size:12px;color:#2D9E6B;">Send Alert</a>
            </td>
            <td style="padding:14px;">
              <form method="POST" action="/public/admin/mark-paid.php" style="display:inline;">
                <input type="hidden" name="client_id" value="<?= $p[0] ?>">
                <input type="hidden" name="amount" value="<?= $p[3] ?>">
                <input type="text" name="txn_ref" placeholder="UTR/Ref" style="background:rgba(255,255,255,0.05);border:1px solid rgba(201,168,76,0.2);border-radius:6px;padding:6px 10px;font-size:12px;color:var(--white);width:90px;margin-right:6px;">
                <button type="submit" class="btn btn-gold" style="padding:6px 14px;font-size:12px;" onclick="return confirm('Mark as paid?')">Mark Paid</button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</div>
<?php include '../../includes/footer.php'; ?>