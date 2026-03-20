<?php
require_once '../../config/config.php';
require_once '../../includes/auth.php';
startClientSession();
require_once '../../includes/db.php';

if (session_status() === PHP_SESSION_NONE) session_start();

// Must have come from registration or be logged in
if (!isset($_SESSION['reg_user_id']) && !isset($_SESSION['user_id'])) {
    header('Location: ' . SITE_URL . '/public/register.php');
    exit;
}

$userId  = $_SESSION['reg_user_id'] ?? $_SESSION['user_id'];
$name    = $_SESSION['reg_name']    ?? $_SESSION['user_name'] ?? 'Investor';
$error   = '';
$success = false;

// Handle upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $uploadDir = dirname(__DIR__, 2) . '/uploads/kyc/' . $userId . '/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

    $docTypes  = ['aadhaar_front','aadhaar_back','pan','selfie','bank_proof'];
    $uploaded  = 0;
    $errors    = [];

    foreach ($docTypes as $type) {
        if (!isset($_FILES[$type]) || $_FILES[$type]['error'] === UPLOAD_ERR_NO_FILE) continue;

        $file = $_FILES[$type];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = "Error uploading $type.";
            continue;
        }

        // Validate file type
        $allowed = ['image/jpeg','image/png','image/jpg','application/pdf'];
        $finfo   = finfo_open(FILEINFO_MIME_TYPE);
        $mime    = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime, $allowed)) {
            $errors[] = ucfirst(str_replace('_',' ',$type)) . ': only JPG, PNG, PDF allowed.';
            continue;
        }

        if ($file['size'] > 5 * 1024 * 1024) {
            $errors[] = ucfirst(str_replace('_',' ',$type)) . ': file must be under 5MB.';
            continue;
        }

        $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = $type . '_' . time() . '.' . $ext;
        $destPath = $uploadDir . $filename;

        if (move_uploaded_file($file['tmp_name'], $destPath)) {
            $db = getDB();
            // Remove old doc of same type
            $del = $db->prepare("DELETE FROM kyc_documents WHERE user_id = ? AND doc_type = ?");
            $del->execute([$userId, $type]);
            // Insert new
            $ins = $db->prepare("INSERT INTO kyc_documents (user_id, doc_type, file_path, status, uploaded_at) VALUES (?, ?, ?, 'pending', NOW())");
            $ins->execute([$userId, $type, 'uploads/kyc/' . $userId . '/' . $filename]);
            $uploaded++;
        }
    }

    if (!empty($errors)) {
        $error = implode('<br>', $errors);
    } elseif ($uploaded > 0) {
        // Clear reg session vars
        unset($_SESSION['reg_user_id'], $_SESSION['reg_client_id'], $_SESSION['reg_name']);
        $success = true;
    } else {
        $error = 'Please select at least one document to upload.';
    }
}

$pageTitle = 'KYC Upload — SPFMC';
include '../../includes/header.php';
?>
<div style="padding-top:80px;"></div>
<section class="section">
  <div class="container" style="max-width:700px;">

    <div class="text-center fade-up" style="margin-bottom:48px;">
      <div class="section-tag">Step 2 of 3</div>
      <h1 class="section-title">Upload Your <span class="text-gold">KYC Documents</span></h1>
      <div class="gold-line center"></div>
      <p class="section-sub" style="margin:0 auto;">Securely encrypted. Used only for identity verification by Mr. Siddharth Pawar's team.</p>
    </div>

    <!-- Progress -->
    <div style="display:flex;margin-bottom:48px;" class="fade-up">
      <?php foreach(['Personal Info','KYC Documents','Agreement & Pay'] as $i => $s): ?>
      <div style="flex:1;position:relative;">
        <div style="display:flex;flex-direction:column;align-items:center;">
          <div style="width:36px;height:36px;border-radius:50%;background:<?= $i===0?'rgba(45,158,107,0.2)':($i===1?'var(--gold)':'rgba(201,168,76,0.15)') ?>;border:2px solid <?= $i===0?'#2D9E6B':($i===1?'var(--gold)':'rgba(201,168,76,0.3)') ?>;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;color:<?= $i===0?'#2D9E6B':($i===1?'var(--navy)':'var(--white-dim)') ?>;margin-bottom:8px;">
            <?= $i===0?'✓':($i+1) ?>
          </div>
          <span style="font-size:11px;color:<?= $i===1?'var(--gold)':'var(--white-faint)' ?>;text-align:center;"><?= $s ?></span>
        </div>
        <?php if ($i < 2): ?>
        <div style="position:absolute;top:18px;left:calc(50% + 18px);right:calc(-50% + 18px);height:2px;background:<?= $i===0?'rgba(45,158,107,0.4)':'rgba(201,168,76,0.2)' ?>;"></div>
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>

    <?php if ($success): ?>
    <!-- Success State -->
    <div class="card fade-up" style="text-align:center;padding:60px 40px;">
      <div style="width:72px;height:72px;border-radius:50%;background:rgba(45,158,107,0.15);border:2px solid #2D9E6B;display:flex;align-items:center;justify-content:center;margin:0 auto 24px;">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#2D9E6B" stroke-width="2.5"><path d="M5 13l4 4L19 7"/></svg>
      </div>
      <h2 style="font-size:24px;font-weight:800;margin-bottom:12px;">Documents Submitted!</h2>
      <p style="color:var(--white-dim);font-size:15px;margin-bottom:8px;">Welcome, <strong style="color:var(--white);"><?= htmlspecialchars($name) ?></strong>!</p>
      <p style="color:var(--white-dim);font-size:14px;max-width:420px;margin:0 auto 32px;line-height:1.8;">Your KYC documents have been submitted successfully. Our team will verify them within <strong style="color:var(--gold);">24 working hours</strong>. You will receive a WhatsApp notification once verified.</p>
      <div style="background:rgba(201,168,76,0.06);border:1px solid rgba(201,168,76,0.2);border-radius:var(--radius);padding:16px 20px;margin-bottom:32px;text-align:left;">
        <p style="font-size:13px;color:var(--white-dim);line-height:1.8;">
          📞 <strong style="color:var(--white);">Next steps:</strong><br>
          1. Our team verifies your KYC (within 24 hrs)<br>
          2. We contact you to discuss your investment plan<br>
          3. You sign the CA-drafted agreement<br>
          4. Transfer your investment and start earning
        </p>
      </div>
      <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
        <a href="<?= $base ?>/public/client/login.php" class="btn btn-gold">Login to Dashboard</a>
        <a href="<?= $base ?>/public/contact.php" class="btn btn-outline">Contact Us</a>
      </div>
    </div>

    <?php else: ?>
    <!-- Upload Form -->
    <div class="card fade-up fade-up-d1">

      <?php if ($error): ?>
      <div style="background:rgba(192,57,43,0.12);border:1px solid var(--danger);border-radius:var(--radius);padding:14px 18px;margin-bottom:24px;font-size:14px;color:#e74c3c;">
        <?= $error ?>
      </div>
      <?php endif; ?>

      <form method="POST" enctype="multipart/form-data" id="kycForm">
        <?php
        $docs = [
          ['aadhaar_front','Aadhaar Card — Front Side','Upload the front of your Aadhaar card','image/*'],
          ['aadhaar_back', 'Aadhaar Card — Back Side', 'Upload the back of your Aadhaar card','image/*'],
          ['pan',          'PAN Card',                 'Upload a clear photo or scan of PAN card','image/*'],
          ['selfie',       'Your Recent Photo',        'A clear recent photo or selfie','image/*'],
          ['bank_proof',   'Bank Account Proof',       'Cancelled cheque or passbook first page','image/*,application/pdf'],
        ];
        foreach ($docs as $d):
        ?>
        <div id="zone_<?= $d[0] ?>" style="margin-bottom:16px;padding:18px 20px;border:1.5px dashed rgba(201,168,76,0.2);border-radius:var(--radius);transition:all 0.3s;">
          <label class="form-label" style="margin-bottom:4px;"><?= $d[1] ?> *</label>
          <p style="font-size:12px;color:var(--white-faint);margin-bottom:12px;"><?= $d[2] ?></p>
          <input type="file" name="<?= $d[0] ?>" accept="<?= $d[3] ?>"
            style="display:block;width:100%;font-size:13px;color:var(--white-dim);cursor:pointer;"
            onchange="markUploaded('<?= $d[0] ?>', this)">
          <div id="tick_<?= $d[0] ?>" style="display:none;margin-top:8px;font-size:12px;color:#2D9E6B;font-weight:600;">✓ File selected</div>
        </div>
        <?php endforeach; ?>

        <div style="background:rgba(201,168,76,0.05);border:1px solid rgba(201,168,76,0.15);border-radius:var(--radius);padding:14px 18px;margin:20px 0;font-size:13px;color:var(--white-dim);line-height:1.7;">
          ✅ Accepted: <strong style="color:var(--white);">JPG, PNG, PDF</strong> — Max 5MB per file. Documents must be clear and fully visible.
        </div>

        <button type="submit" class="btn btn-gold btn-lg" style="width:100%;justify-content:center;">
          Submit KYC Documents
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </button>
      </form>
    </div>
    <?php endif; ?>

  </div>
</section>

<script>
function markUploaded(id, input) {
  const zone = document.getElementById('zone_' + id);
  const tick = document.getElementById('tick_' + id);
  if (input.files && input.files[0]) {
    tick.style.display = 'block';
    zone.style.borderColor = 'rgba(45,158,107,0.5)';
    zone.style.background  = 'rgba(45,158,107,0.03)';
  }
}
</script>
<?php include '../../includes/footer.php'; ?>
