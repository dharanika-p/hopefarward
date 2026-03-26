<?php
// ================================================================
// index.php — Home Page
// ================================================================
$page_title = 'Home';
require_once 'includes/db.php';
require_once 'includes/header.php';

/* ── Volunteer form submission ── */
$vol_ok  = false;
$vol_err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['vol_submit'])) {
  $name  = trim($_POST['v_name']  ?? '');
  $email = trim($_POST['v_email'] ?? '');
  $phone = trim($_POST['v_phone'] ?? '');
  $skills= trim($_POST['v_skills']?? '');
  $avail = trim($_POST['v_avail'] ?? '');
  if (!$name||!$email||!$phone||!$skills||!$avail) {
    $vol_err = 'All fields are required.';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $vol_err = 'Please enter a valid email address.';
  } else {
    $st = $conn->prepare("INSERT INTO volunteers (name,email,phone,skills,availability) VALUES(?,?,?,?,?)");
    $st->bind_param('sssss',$name,$email,$phone,$skills,$avail);
    $vol_ok = $st->execute();
    if (!$vol_ok) $vol_err = 'Something went wrong. Try again.';
    $st->close();
  }
}

/* ── Progress bar data ── */
$res = $conn->query("SELECT COALESCE(SUM(amount),0) AS t, COUNT(*) AS c FROM donations");
$row = $res->fetch_assoc();
$raised = (float)$row['t']; $donors = (int)$row['c'];
$goal   = 100000;
$pct    = min(round($raised/$goal*100), 100);
?>

<!-- ================================================================ HERO -->
<section class="hero">
  <canvas id="heroCanvas" class="hero-particles"></canvas>
  <div class="container">
    <div class="hero-content">
      <div class="hero-badge"><i class="fa fa-star"></i> Empowering Communities Since 2010</div>
      <h1 class="hero-title">
        Every Child Deserves<br>A <span class="hl">Brighter</span> Future
      </h1>
      <p class="hero-sub">
        We work in the most underserved corners of India — educating children, providing clean water,
        empowering women, and delivering healthcare where it matters most.
        <strong>Your support changes lives today.</strong>
      </p>
      <div class="hero-actions">
        <a href="donate.php"  class="btn btn-primary"><i class="fa fa-heart"></i> Donate Now</a>
        <a href="about.php"   class="btn btn-outline"><i class="fa fa-play-circle"></i> Our Story</a>
      </div>
      <div class="hero-stats">
        <div class="hs-item"><div class="num">50K+</div><div class="lbl2">Lives Changed</div></div>
        <div class="hs-item"><div class="num">120+</div><div class="lbl2">Villages Reached</div></div>
        <div class="hs-item"><div class="num">₹2Cr+</div><div class="lbl2">Funds Raised</div></div>
      </div>
    </div>
  </div>
  <div class="scroll-down"><div class="mouse-wrap"></div>Scroll</div>
</section>

<!-- ================================================================ PROGRESS -->
<section class="prog-section">
  <div class="container">
    <div class="prog-grid">
      <div class="aos">
        <div class="lbl">Current Campaign</div>
        <h2 class="h2" style="color:#fff">Help Us Reach <span>₹1,00,000</span> This Month</h2>
        <p class="sub" style="color:rgba(255,255,255,.68)">Your donation funds education kits, meals, and healthcare for children in Tamil Nadu's rural belt. Every rupee is accounted for.</p>
        <br>
        <a href="donate.php" class="btn btn-primary" style="margin-top:8px"><i class="fa fa-heart"></i> Donate Now</a>
      </div>
      <div class="aos d2">
        <div class="prog-card">
          <div class="prog-info">
            <div>
              <div class="prog-raised">₹<?= number_format($raised,0) ?></div>
              <div style="font-size:.78rem;color:rgba(255,255,255,.45)">raised so far</div>
            </div>
            <div class="prog-goal">Goal: ₹<?= number_format($goal,0) ?></div>
          </div>
          <div class="prog-track">
            <div class="prog-fill" data-w="<?= $pct ?>"></div>
          </div>
          <div class="prog-meta"><span><?= $pct ?>% Funded</span><span><?= $donors ?> Donors</span></div>
          <div class="prog-donors">
            <div class="pd-stat"><div class="val"><?= $donors ?></div><div class="lbl3">Donors</div></div>
            <div class="pd-stat"><div class="val"><?= max(0,100-$donors) ?></div><div class="lbl3">Needed</div></div>
            <div class="pd-stat"><div class="val"><?= $pct ?>%</div><div class="lbl3">Reached</div></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================================================================ CAUSES PREVIEW -->
<section class="section">
  <div class="container">
    <div class="tc aos"><div class="lbl">What We Do</div><h2 class="h2">Our <span>Causes</span></h2><p class="sub">From classrooms to clinics, we address India's most urgent community needs.</p></div>
    <div class="causes-grid">
      <?php
      $causes=[
        ['Education','Child Education Initiative','Providing school supplies, scholarships, and digital tools to 5,000+ children across 40 rural schools.',72,100,'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=600&q=70'],
        ['Clean Water','Safe Water for All','Installing purification systems and borewells in 25 villages where 15,000+ people lack safe drinking water.',58,100,'https://images.unsplash.com/photo-1594122230689-45899d9e6f69?w=600&q=70'],
        ['Women','Women Empowerment','Vocational training, microfinance, and mentorship for 800+ women entrepreneurs building sustainable livelihoods.',85,100,'https://images.unsplash.com/photo-1559027615-cd4628902d4a?w=600&q=70'],
      ];
      foreach($causes as $i=>$c):
        $p2=round($c[3]/$c[4]*100);
      ?>
      <div class="cause-card aos d<?= $i+1 ?>">
        <div class="cc-img">
          <img src="<?= $c[5] ?>" alt="<?= htmlspecialchars($c[0]) ?>">
          <span class="cc-badge"><?= htmlspecialchars($c[0]) ?></span>
        </div>
        <div class="cc-body">
          <h3 class="cc-title"><?= htmlspecialchars($c[1]) ?></h3>
          <p class="cc-text"><?= htmlspecialchars($c[2]) ?></p>
          <div class="mini-track"><div class="mini-fill" data-w="<?= $p2 ?>"></div></div>
          <div class="mini-labels"><span>Raised: <strong>₹<?= number_format($c[3]*1000) ?></strong></span><span>Goal: ₹<?= number_format($c[4]*1000) ?></span></div>
          <br>
          <a href="donate.php" class="btn btn-outline-o" style="padding:9px 20px;font-size:.82rem">Donate to This</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="tc" style="margin-top:36px"><a href="causes.php" class="btn btn-navy"><i class="fa fa-th-large"></i> View All Causes</a></div>
  </div>
</section>

<!-- ================================================================ IMPACT STATS -->
<section class="impact-section">
  <div class="container">
    <div class="tc aos" style="position:relative;z-index:1">
      <div class="lbl" style="color:#fdba74">Our Impact</div>
      <h2 class="h2" style="color:#fff">Numbers That Tell Our <span>Story</span></h2>
    </div>
    <div class="stats-grid">
      <?php
      $stats=[['fa-child','52000','+','Children Helped'],['fa-tint','120','+','Villages Covered'],
              ['fa-graduation-cap','8500','+','Scholarships Given'],['fa-hand-holding-heart','1200','+','Active Volunteers']];
      foreach($stats as $j=>$s):?>
      <div class="stat-card aos d<?= $j+1 ?>">
        <div class="stat-icon"><i class="fa <?= $s[0] ?>"></i></div>
        <div class="stat-num"><span class="ctr" data-target="<?= $s[1] ?>">0</span><span class="stat-sfx"><?= $s[2] ?></span></div>
        <div class="stat-lbl"><?= $s[3] ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ================================================================ VOLUNTEER FORM -->
<section class="vol-section" id="volunteer">
  <div class="container">
    <div class="vol-grid">
      <div class="aos">
        <div class="lbl">Get Involved</div>
        <h2 class="h2">Be the <span>Change</span> You Want to See</h2>
        <p class="sub">Whether you have a few hours or a full week — your skills can transform a life.</p>
        <ul class="vol-perks">
          <li><i class="fa fa-check-circle"></i> Work with inspiring communities across Tamil Nadu</li>
          <li><i class="fa fa-check-circle"></i> Apply professional skills for social good</li>
          <li><i class="fa fa-check-circle"></i> Get certified volunteer experience letter</li>
          <li><i class="fa fa-check-circle"></i> Join a network of 1,200+ changemakers</li>
          <li><i class="fa fa-check-circle"></i> Training and mentorship provided</li>
        </ul>
        <img src="https://images.unsplash.com/photo-1593113598332-cd288d649433?w=500&q=60" alt="Volunteers" class="vol-img">
      </div>

      <div class="aos d2">
        <div class="form-card">
          <h3><i class="fa fa-hands-helping"></i> Join as a Volunteer</h3>
          <?php if($vol_ok):?>
          <div class="alert alert-ok"><i class="fa fa-check-circle"></i> Thank you! Your application was received. We'll contact you soon.</div>
          <?php elseif($vol_err):?>
          <div class="alert alert-err"><i class="fa fa-exclamation-circle"></i> <?= htmlspecialchars($vol_err) ?></div>
          <?php endif;?>
          <form id="volunteerForm" method="POST" action="#volunteer" novalidate>
            <div class="fg">
              <label for="v_name">Full Name <span>*</span></label>
              <input type="text" class="fc" id="v_name" name="v_name" placeholder="Your full name" value="<?= htmlspecialchars($_POST['v_name']??'') ?>" required>
              <div class="fe" id="v_name_e"></div>
            </div>
            <div class="form-row">
              <div class="fg">
                <label for="v_email">Email <span>*</span></label>
                <input type="email" class="fc" id="v_email" name="v_email" placeholder="you@email.com" value="<?= htmlspecialchars($_POST['v_email']??'') ?>" required>
                <div class="fe" id="v_email_e"></div>
              </div>
              <div class="fg">
                <label for="v_phone">Phone <span>*</span></label>
                <input type="tel" class="fc" id="v_phone" name="v_phone" placeholder="9876543210" value="<?= htmlspecialchars($_POST['v_phone']??'') ?>" required>
                <div class="fe" id="v_phone_e"></div>
              </div>
            </div>
            <div class="fg">
              <label for="v_skills">Your Skills <span>*</span></label>
              <input type="text" class="fc" id="v_skills" name="v_skills" placeholder="e.g. Teaching, Medical, IT, Photography" value="<?= htmlspecialchars($_POST['v_skills']??'') ?>" required>
              <div class="fe" id="v_skills_e"></div>
            </div>
            <div class="fg">
              <label for="v_avail">Availability <span>*</span></label>
              <select class="fc" id="v_avail" name="v_avail" required>
                <option value="">— Select —</option>
                <?php foreach(['Weekdays','Weekends','Both Weekdays & Weekends','Flexible / Remote'] as $opt):?>
                <option value="<?= $opt ?>" <?= ($_POST['v_avail']??'')===$opt?'selected':'' ?>><?= $opt ?></option>
                <?php endforeach;?>
              </select>
              <div class="fe" id="v_avail_e"></div>
            </div>
            <button type="submit" name="vol_submit" class="btn btn-primary" style="width:100%;justify-content:center">
              <i class="fa fa-paper-plane"></i> Submit Application
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================================================================ TESTIMONIALS -->
<section class="testi-section">
  <div class="container">
    <div class="tc aos"><div class="lbl">Testimonials</div><h2 class="h2">Voices of <span>Hope</span></h2><p class="sub">Real stories from lives transformed by your generosity.</p></div>
    <div class="swiper swiper-testi aos d1">
      <div class="swiper-wrapper">
        <?php
        $testis=[
          ['Lakshmi Devi','Mother, Villupuram','Because of HopeForward's scholarship, my daughter can now study engineering. She is the first graduate in our family. Three years ago I had given up hope.','https://randomuser.me/api/portraits/women/44.jpg'],
          ['Arjun Sharma','Software Engineer & Volunteer','Volunteering in Dharmapuri changed my perspective on life. Teaching kids who walk 8 km to school every day — that\'s both humbling and inspiring.','https://randomuser.me/api/portraits/men/32.jpg'],
          ['Murugan Selvaraj','Farmer, Tirunelveli','The clean water project eliminated waterborne diseases in our village. My children no longer fall sick every monsoon. HopeForward gave us our health back.','https://randomuser.me/api/portraits/men/67.jpg'],
          ['Meena Krishnamurthy','Entrepreneur, Salem','I started my tailoring business with a ₹15,000 microloan. Today I employ 5 women from my village. Thank you for believing in us.','https://randomuser.me/api/portraits/women/68.jpg'],
          ['Priya Nair','Recurring Donor, Bangalore','I get detailed impact reports every quarter. I know exactly where my money goes. That transparency keeps me donating year after year.','https://randomuser.me/api/portraits/women/55.jpg'],
        ];
        foreach($testis as $t):?>
        <div class="swiper-slide">
          <div class="testi-card">
            <div class="testi-stars">★★★★★</div>
            <p class="testi-text">"<?= htmlspecialchars($t[2]) ?>"</p>
            <div class="testi-author">
              <div class="testi-av"><img src="<?= $t[3] ?>" alt="<?= htmlspecialchars($t[0]) ?>"></div>
              <div><div class="testi-name"><?= htmlspecialchars($t[0]) ?></div><div class="testi-role"><?= htmlspecialchars($t[1]) ?></div></div>
            </div>
          </div>
        </div>
        <?php endforeach;?>
      </div>
      <div class="swiper-pagination"></div>
    </div>
  </div>
</section>

<!-- ================================================================ CTA -->
<section class="cta-section">
  <div class="container">
    <div class="cta-inner">
      <div><h2>Ready to Change a Life Today?</h2><p>Every rupee goes directly to programs. No overhead games. Full transparency guaranteed.</p></div>
      <div class="cta-actions">
        <a href="donate.php"  class="btn btn-navy"><i class="fa fa-heart"></i> Donate Now</a>
        <a href="contact.php" class="btn btn-outline"><i class="fa fa-envelope"></i> Contact Us</a>
      </div>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
