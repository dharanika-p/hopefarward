<?php
$page_title='Donate';
require_once 'includes/db.php';
require_once 'includes/header.php';

$don_ok  = false;
$don_err = '';

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['don_submit'])) {
  $name    = trim($_POST['d_name']    ?? '');
  $email   = trim($_POST['d_email']   ?? '');
  $amount  = floatval($_POST['amount'] ?? 0);
  $message = trim($_POST['d_msg']     ?? '');

  if (!$name||!$email||$amount<100) {
    $don_err = 'All required fields must be filled. Minimum donation: ₹100.';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $don_err = 'Please enter a valid email address.';
  } else {
    $st = $conn->prepare("INSERT INTO donations (name,email,amount,message) VALUES(?,?,?,?)");
    $st->bind_param('ssds',$name,$email,$amount,$message);
    $don_ok = $st->execute();
    if (!$don_ok) $don_err = 'Something went wrong. Please try again.';
    $st->close();
  }
}

/* Progress */
$r2  = $conn->query("SELECT COALESCE(SUM(amount),0) AS t FROM donations")->fetch_assoc();
$raised=$r2['t']; $goal=100000; $pct=min(round($raised/$goal*100),100);

/* Recent donations */
$recent=[];
$rr=$conn->query("SELECT name,amount,date FROM donations ORDER BY date DESC LIMIT 6");
if($rr) while($row=$rr->fetch_assoc()) $recent[]=$row;
?>
<section class="page-hero">
  <div class="container page-hero-body">
    <div class="breadcrumb"><a href="index.php">Home</a><i class="fa fa-chevron-right"></i>Donate</div>
    <h1>Make a <span>Donation</span></h1>
    <p style="color:rgba(255,255,255,.7);margin-top:8px">Your generosity is the fuel that keeps communities moving forward.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="donate-grid">

      <!-- Form -->
      <div class="donate-card aos">
        <h2>Complete Your Donation</h2>
        <p>100% of your donation funds our programs. We hold 12A & 80G tax exemptions.</p>

        <?php if($don_ok):?>
        <div class="alert alert-ok" style="font-size:.95rem;padding:18px">
          <i class="fa fa-check-circle" style="font-size:1.3rem"></i>
          <div><strong>Thank you, <?= htmlspecialchars($_POST['d_name']) ?>! 🎉</strong><br>
          Your donation of <strong>₹<?= number_format(floatval($_POST['amount']),2) ?></strong> has been recorded.
          A receipt will be sent to <?= htmlspecialchars($_POST['d_email']) ?>.</div>
        </div>
        <?php elseif($don_err):?>
        <div class="alert alert-err"><i class="fa fa-exclamation-circle"></i><?= htmlspecialchars($don_err) ?></div>
        <?php endif;?>

        <form id="donationForm" method="POST" action="donate.php" novalidate>
          <div class="fg">
            <label>Select Amount <span>*</span></label>
            <div class="amount-opts">
              <button type="button" class="amt-btn" data-amount="500">₹500</button>
              <button type="button" class="amt-btn" data-amount="1000">₹1,000</button>
              <button type="button" class="amt-btn active" data-amount="2500">₹2,500</button>
              <button type="button" class="amt-btn" data-amount="5000">₹5,000</button>
              <button type="button" class="amt-btn" data-amount="10000">₹10,000</button>
            </div>
            <input type="number" class="fc" id="amount" name="amount" placeholder="Or enter custom amount (min ₹100)" value="2500" min="100" required>
            <div class="fe" id="amount_e"></div>
          </div>
          <div class="form-row">
            <div class="fg">
              <label for="d_name">Full Name <span>*</span></label>
              <input type="text" class="fc" id="d_name" name="d_name" placeholder="Your full name" value="<?= htmlspecialchars($_POST['d_name']??'') ?>" required>
              <div class="fe" id="d_name_e"></div>
            </div>
            <div class="fg">
              <label for="d_email">Email Address <span>*</span></label>
              <input type="email" class="fc" id="d_email" name="d_email" placeholder="you@example.com" value="<?= htmlspecialchars($_POST['d_email']??'') ?>" required>
              <div class="fe" id="d_email_e"></div>
            </div>
          </div>
          <div class="fg">
            <label for="d_msg">Message (Optional)</label>
            <textarea class="fc" id="d_msg" name="d_msg" placeholder="Leave a message of hope for the children..."><?= htmlspecialchars($_POST['d_msg']??'') ?></textarea>
          </div>

          <!-- Mini progress -->
          <div style="background:var(--off);border-radius:var(--rs);padding:14px;margin-bottom:18px">
            <div style="display:flex;justify-content:space-between;font-size:.78rem;margin-bottom:7px">
              <span style="color:var(--g500)">Monthly Campaign</span>
              <span style="color:var(--orange);font-weight:700"><?= $pct ?>%</span>
            </div>
            <div class="prog-track" style="background:var(--g200)"><div class="prog-fill" data-w="<?= $pct ?>"></div></div>
            <div style="font-size:.72rem;color:var(--g500);margin-top:5px">₹<?= number_format($raised) ?> raised of ₹<?= number_format($goal) ?> goal</div>
          </div>

          <button type="submit" name="don_submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:15px;font-size:1rem">
            <i class="fa fa-heart"></i> Donate Now
          </button>
          <p style="text-align:center;font-size:.74rem;color:var(--g500);margin-top:12px"><i class="fa fa-lock" style="color:var(--orange)"></i> Secure. 80G tax receipt provided.</p>
        </form>
      </div>

      <!-- Sidebar -->
      <div class="donate-info">
        <div class="trust-card aos d1">
          <h3><i class="fa fa-shield-alt"></i> Why Donate with Us?</h3>
          <?php foreach(['80G Tax Exemption Certificate','Registered under Societies Act','FCRA Registered for Foreign Donations','Annual Audited Accounts Published','100% funds go to programs','Quarterly donor impact reports'] as $tb):?>
          <div class="trust-badge"><i class="fa fa-check-circle"></i> <?= $tb ?></div>
          <?php endforeach;?>
        </div>

        <div class="recent-card aos d2">
          <h3><i class="fa fa-history" style="color:var(--orange);margin-right:7px"></i>Recent Donations</h3>
          <?php if(empty($recent)):?>
          <p style="color:var(--g500);font-size:.85rem">Be the first to donate today!</p>
          <?php else: foreach($recent as $d):
            $init=strtoupper(substr($d['name'],0,1));
            $parts=explode(' ',$d['name']);
            $masked=$parts[0][0].'****'.(isset($parts[1])?' '.$parts[1][0].'.':'');
          ?>
          <div class="rd-item">
            <div class="rd-av"><?= $init ?></div>
            <div><div class="rd-name"><?= htmlspecialchars($masked) ?></div><div class="rd-time"><?= date('d M Y',strtotime($d['date'])) ?></div></div>
            <div class="rd-amount">₹<?= number_format($d['amount'],0) ?></div>
          </div>
          <?php endforeach; endif;?>
        </div>

        <div style="background:var(--off);border-radius:var(--r);padding:22px" class="aos d3">
          <h3 style="font-family:var(--fh);font-size:.92rem;font-weight:700;color:var(--navy);margin-bottom:12px"><i class="fa fa-hands-helping" style="color:var(--orange);margin-right:7px"></i>Other Ways to Help</h3>
          <ul>
            <?php foreach(['Become a Volunteer'=>'index.php#volunteer','Corporate CSR Partner'=>'contact.php','Sponsor a Child\'s Education'=>'donate.php','Set Up a Fundraiser'=>'contact.php'] as $lbl=>$href):?>
            <li style="margin-bottom:9px"><a href="<?= $href ?>" style="font-size:.85rem;color:var(--navy);display:flex;align-items:center;gap:7px"><i class="fa fa-chevron-right" style="color:var(--orange);font-size:.65rem"></i><?= $lbl ?></a></li>
            <?php endforeach;?>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>
<?php require_once 'includes/footer.php';?>
