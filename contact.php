<?php
$page_title='Contact Us';
require_once 'includes/db.php';
require_once 'includes/header.php';

$con_ok  = false;
$con_err = '';

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['con_submit'])) {
  $name    = trim($_POST['c_name']    ?? '');
  $email   = trim($_POST['c_email']   ?? '');
  $subject = trim($_POST['c_subject'] ?? '');
  $message = trim($_POST['c_message'] ?? '');

  if (!$name||!$email||!$subject||!$message) {
    $con_err = 'All fields are required.';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $con_err = 'Please enter a valid email address.';
  } elseif (strlen($message)<10) {
    $con_err = 'Message must be at least 10 characters.';
  } else {
    $st = $conn->prepare("INSERT INTO contacts (name,email,subject,message) VALUES(?,?,?,?)");
    $st->bind_param('ssss',$name,$email,$subject,$message);
    $con_ok = $st->execute();
    if (!$con_ok) $con_err = 'Something went wrong. Please try again.';
    $st->close();
  }
}
?>
<section class="page-hero">
  <div class="container page-hero-body">
    <div class="breadcrumb"><a href="index.php">Home</a><i class="fa fa-chevron-right"></i>Contact</div>
    <h1><span>Get in</span> Touch</h1>
    <p style="color:rgba(255,255,255,.7);margin-top:8px">We'd love to hear from you — volunteer, partner, or just say hello.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="contact-grid">
      <div class="ci-cards aos">
        <?php
        $cinfo=[
          ['fa-map-marker-alt','Our Office','42 Hope Street, Anna Nagar<br>Chennai, Tamil Nadu 600040'],
          ['fa-phone','Phone','+91 98765 43210<br>+91 44 2345 6789'],
          ['fa-envelope','Email','hope@hopeforward.org<br>volunteer@hopeforward.org'],
          ['fa-clock','Office Hours','Monday – Saturday<br>9:00 AM – 6:00 PM IST'],
        ];
        foreach($cinfo as $ci):?>
        <div class="ci-card">
          <div class="ci-icon"><i class="fa <?= $ci[0] ?>"></i></div>
          <div class="ci-txt"><h4><?= $ci[1] ?></h4><p><?= $ci[2] ?></p></div>
        </div>
        <?php endforeach;?>
        <div style="background:var(--navy);border-radius:var(--r);padding:22px">
          <h4 style="font-family:var(--fh);font-size:.88rem;font-weight:700;color:#fff;margin-bottom:14px">Follow Our Journey</h4>
          <div style="display:flex;gap:10px;flex-wrap:wrap">
            <?php foreach(['fab fa-facebook-f'=>'Facebook','fab fa-instagram'=>'Instagram','fab fa-youtube'=>'YouTube','fab fa-x-twitter'=>'Twitter'] as $ic=>$lbl):?>
            <a href="#" style="display:flex;align-items:center;gap:7px;background:rgba(255,255,255,.08);color:rgba(255,255,255,.7);padding:8px 14px;border-radius:7px;font-size:.8rem;transition:background .2s" onmouseover="this.style.background='var(--orange)'" onmouseout="this.style.background='rgba(255,255,255,.08)'">
              <i class="<?= $ic ?>"></i> <?= $lbl ?>
            </a>
            <?php endforeach;?>
          </div>
        </div>
      </div>

      <div class="contact-form-card aos d2">
        <div class="lbl">Send a Message</div>
        <h2 class="h2" style="font-size:1.7rem;margin-bottom:7px">We'd Love to <span>Hear</span> from You</h2>
        <p style="color:var(--g500);font-size:.875rem;margin-bottom:26px">Our team responds within 24 hours.</p>

        <?php if($con_ok):?>
        <div class="alert alert-ok"><i class="fa fa-check-circle"></i><div><strong>Message received!</strong> Thank you, <?= htmlspecialchars($_POST['c_name']) ?>. We'll reply to <strong><?= htmlspecialchars($_POST['c_email']) ?></strong> within 24 hours.</div></div>
        <?php elseif($con_err):?>
        <div class="alert alert-err"><i class="fa fa-exclamation-circle"></i><?= htmlspecialchars($con_err) ?></div>
        <?php endif;?>

        <form id="contactForm" method="POST" action="contact.php" novalidate>
          <div class="form-row">
            <div class="fg">
              <label for="c_name">Full Name <span>*</span></label>
              <input type="text" class="fc" id="c_name" name="c_name" placeholder="Your name" value="<?= htmlspecialchars($_POST['c_name']??'') ?>" required>
              <div class="fe" id="c_name_e"></div>
            </div>
            <div class="fg">
              <label for="c_email">Email <span>*</span></label>
              <input type="email" class="fc" id="c_email" name="c_email" placeholder="you@example.com" value="<?= htmlspecialchars($_POST['c_email']??'') ?>" required>
              <div class="fe" id="c_email_e"></div>
            </div>
          </div>
          <div class="fg">
            <label for="c_subject">Subject <span>*</span></label>
            <input type="text" class="fc" id="c_subject" name="c_subject" placeholder="e.g. Volunteer Inquiry, Partnership" value="<?= htmlspecialchars($_POST['c_subject']??'') ?>" required>
            <div class="fe" id="c_subject_e"></div>
          </div>
          <div class="fg">
            <label for="c_message">Message <span>*</span></label>
            <textarea class="fc" id="c_message" name="c_message" placeholder="How can we help, or how would you like to get involved?" required><?= htmlspecialchars($_POST['c_message']??'') ?></textarea>
            <div class="fe" id="c_message_e"></div>
          </div>
          <button type="submit" name="con_submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:14px">
            <i class="fa fa-paper-plane"></i> Send Message
          </button>
        </form>
      </div>
    </div>
  </div>
</section>
<?php require_once 'includes/footer.php';?>
