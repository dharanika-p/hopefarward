<?php
$page_title='About Us';
require_once 'includes/db.php';
require_once 'includes/header.php';
?>
<section class="page-hero">
  <div class="container page-hero-body">
    <div class="breadcrumb"><a href="index.php">Home</a><i class="fa fa-chevron-right"></i>About Us</div>
    <h1>About <span>HopeForward</span></h1>
    <p style="color:rgba(255,255,255,.7);max-width:480px;margin-top:8px">A movement born from empathy, driven by action.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="about-story">
      <div class="about-img-wrap aos">
        <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=700&q=70" alt="Our Story">
        <div class="about-badge"><div class="yrs">14</div><div class="ytxt">Years of Service</div></div>
      </div>
      <div class="aos d2">
        <div class="lbl">Our Story</div>
        <h2 class="h2">From One Village to <span>120+</span></h2>
        <p style="line-height:1.9;margin-bottom:16px">HopeForward was founded in 2010 by a group of young professionals from Chennai who witnessed stark educational inequality during a weekend trip to Villupuram. What began as a simple "Teach for a Weekend" initiative grew into a full-fledged organization reaching three states.</p>
        <p style="line-height:1.9;margin-bottom:22px">Today we operate in Tamil Nadu, Andhra Pradesh, and Telangana, running programs in education, clean water, healthcare, women's empowerment, and disaster relief — with complete financial transparency.</p>
        <div class="about-vals">
          <div class="val-item"><h4><i class="fa fa-eye" style="color:var(--orange);margin-right:5px"></i>Transparency</h4><p>Every rupee published in annual reports.</p></div>
          <div class="val-item"><h4><i class="fa fa-heart" style="color:var(--orange);margin-right:5px"></i>Compassion</h4><p>We serve with dignity and respect.</p></div>
          <div class="val-item"><h4><i class="fa fa-bolt" style="color:var(--orange);margin-right:5px"></i>Action</h4><p>We bias toward doing, not just planning.</p></div>
          <div class="val-item"><h4><i class="fa fa-users" style="color:var(--orange);margin-right:5px"></i>Community</h4><p>We build with communities, not just for them.</p></div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="tc aos"><div class="lbl">Purpose</div><h2 class="h2">Mission & <span>Vision</span></h2></div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:28px;margin-top:46px">
      <div style="background:#fff;border-radius:var(--r);padding:34px;box-shadow:var(--sh-sm);border-top:4px solid var(--orange)" class="aos d1">
        <div style="font-size:2.3rem;color:var(--orange);margin-bottom:16px"><i class="fa fa-bullseye"></i></div>
        <h3 style="font-family:var(--fh);font-size:1.2rem;font-weight:800;color:var(--navy);margin-bottom:12px">Our Mission</h3>
        <p style="color:var(--body);line-height:1.9">To empower India's most marginalized communities by providing equitable access to quality education, clean water, healthcare, and sustainable livelihoods — with complete transparency and community participation.</p>
      </div>
      <div style="background:var(--navy);border-radius:var(--r);padding:34px;box-shadow:var(--sh-sm)" class="aos d2">
        <div style="font-size:2.3rem;color:var(--orange);margin-bottom:16px"><i class="fa fa-eye"></i></div>
        <h3 style="font-family:var(--fh);font-size:1.2rem;font-weight:800;color:#fff;margin-bottom:12px">Our Vision</h3>
        <p style="color:rgba(255,255,255,.7);line-height:1.9">A self-reliant India where every child can dream without barriers, every family has dignity, and every community has the tools to build its own future — without waiting for anyone's permission.</p>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="tc aos"><div class="lbl">The People</div><h2 class="h2">Meet Our <span>Team</span></h2><p class="sub">Dedicated professionals who left comfortable careers to serve a higher purpose.</p></div>
    <div class="team-grid">
      <?php
      $team=[
        ['Dr. Suresh Rajan','Founder & Executive Director','Former IAS officer. 20 years in social impact.','https://randomuser.me/api/portraits/men/75.jpg'],
        ['Ananya Krishnan','Program Director','15 years across education and gender equity.','https://randomuser.me/api/portraits/women/60.jpg'],
        ['Vijay Anand','Chief Finance Officer','Chartered Accountant ensuring full accountability.','https://randomuser.me/api/portraits/men/43.jpg'],
        ['Deepa Sundaram','Communications Head','Former journalist amplifying community voices.','https://randomuser.me/api/portraits/women/28.jpg'],
      ];
      foreach($team as $k=>$t):?>
      <div class="team-card aos d<?= $k+1 ?>">
        <div class="team-img"><img src="<?= $t[3] ?>" alt="<?= htmlspecialchars($t[0]) ?>"></div>
        <div class="team-body">
          <div class="team-name"><?= htmlspecialchars($t[0]) ?></div>
          <div class="team-role"><?= htmlspecialchars($t[1]) ?></div>
          <p style="font-size:.78rem;color:var(--g500);margin-bottom:12px"><?= htmlspecialchars($t[2]) ?></p>
          <div class="team-soc"><a href="#"><i class="fab fa-linkedin-in"></i></a><a href="#"><i class="fab fa-x-twitter"></i></a><a href="#"><i class="fa fa-envelope"></i></a></div>
        </div>
      </div>
      <?php endforeach;?>
    </div>
  </div>
</section>

<section class="cta-section">
  <div class="container">
    <div class="cta-inner">
      <div><h2>Our work is only possible because of you.</h2><p>Join 1,200+ volunteers and thousands of donors building a better India.</p></div>
      <div class="cta-actions">
        <a href="donate.php" class="btn btn-navy"><i class="fa fa-heart"></i> Donate</a>
        <a href="index.php#volunteer" class="btn btn-outline"><i class="fa fa-hands-helping"></i> Volunteer</a>
      </div>
    </div>
  </div>
</section>
<?php require_once 'includes/footer.php';?>
