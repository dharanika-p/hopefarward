<?php
$page_title='Our Impact';
require_once 'includes/db.php';
require_once 'includes/header.php';
?>
<section class="page-hero">
  <div class="container page-hero-body">
    <div class="breadcrumb"><a href="index.php">Home</a><i class="fa fa-chevron-right"></i>Impact</div>
    <h1>Our <span>Impact</span></h1>
    <p style="color:rgba(255,255,255,.7);margin-top:8px">Fourteen years measured in lives transformed — not just numbers.</p>
  </div>
</section>

<section class="impact-section">
  <div class="container">
    <div class="tc aos" style="position:relative;z-index:1">
      <div class="lbl" style="color:#fdba74">By the Numbers</div>
      <h2 class="h2" style="color:#fff">The Scale of <span>Change</span></h2>
    </div>
    <div class="stats-grid">
      <?php
      $st=[['fa-child','52000','+','Children Educated'],['fa-tint','15000','+','People with Clean Water'],
           ['fa-female','4800','+','Women Empowered'],['fa-heartbeat','30000','+','Patients Treated Free'],
           ['fa-home','120','+','Villages Reached'],['fa-hand-holding-heart','1200','+','Active Volunteers'],
           ['fa-seedling','3500','+','Farmers Trained'],['fa-graduation-cap','8500','+','Scholarships Awarded']];
      foreach($st as $k=>$s):?>
      <div class="stat-card aos d<?= ($k%4)+1 ?>">
        <div class="stat-icon"><i class="fa <?= $s[0] ?>"></i></div>
        <div class="stat-num"><span class="ctr" data-target="<?= $s[1] ?>">0</span><span class="stat-sfx"><?= $s[2] ?></span></div>
        <div class="stat-lbl"><?= $s[3] ?></div>
      </div>
      <?php endforeach;?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="tc aos"><div class="lbl">Stories</div><h2 class="h2">Impact You Can <span>See</span></h2><p class="sub">Behind every statistic is a human story. Here are just a few.</p></div>
    <div class="stories-grid">
      <?php
      $stories=[
        ['Education','From Zero Literacy to Engineering College','Ravi, 19, from Tiruvannamalai was the first in his family to ever read. Today he\'s enrolled at Government Engineering College on our scholarship.','https://images.unsplash.com/photo-1581726707445-75cbe4efc586?w=500&q=70'],
        ['Clean Water','A Borewell That Changed 800 Lives','Kottakuppam hadn\'t had safe water for 6 years. After our borewell installation, waterborne disease cases dropped 94% within one year.','https://images.unsplash.com/photo-1606836591695-4d58a73eba1e?w=500&q=70'],
        ['Women','A ₹15,000 Loan That Built an Empire','Selvi from Salem received a microloan and tailoring training. Today her boutique employs 7 women and turns over ₹4 lakh annually.','https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=500&q=70'],
        ['Healthcare','Mobile Clinic That Saved a Village','In Erode, our mobile clinic caught 12 early-stage TB cases. Early treatment saved all 12 lives and prevented community spread.','https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=500&q=70'],
        ['Livelihood','Organic Farming Ended a Debt Cycle','The Murugan family carried ₹2 lakh in debt for 8 years. After our agriculture training, they earned ₹1.6 lakh profit in their first organic season.','https://images.unsplash.com/photo-1547592180-85f173990554?w=500&q=70'],
        ['Relief','600 Families Back After Cyclone','Within 72 hours of Cyclone Mandous, our teams deployed food kits and water purifiers to 600 families — before any government response arrived.','https://images.unsplash.com/photo-1469571486292-0ba58a3f068b?w=500&q=70'],
      ];
      foreach($stories as $k=>$s):?>
      <div class="story-card aos d<?= ($k%3)+1 ?>">
        <div class="story-img"><img src="<?= $s[3] ?>" alt="<?= htmlspecialchars($s[0]) ?>"></div>
        <div class="story-body">
          <span class="story-tag"><?= htmlspecialchars($s[0]) ?></span>
          <h3 class="story-title"><?= htmlspecialchars($s[1]) ?></h3>
          <p class="story-text"><?= htmlspecialchars($s[2]) ?></p>
        </div>
      </div>
      <?php endforeach;?>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container tc aos">
    <div class="lbl">Transparency</div>
    <h2 class="h2">We Publish <span>Everything</span></h2>
    <p class="sub" style="margin:0 auto 32px">Annual reports, audited accounts, and field photos. Trust is earned through action, not promises.</p>
    <div style="display:flex;justify-content:center;flex-wrap:wrap;gap:14px">
      <a href="#" class="btn btn-primary"><i class="fa fa-file-pdf"></i> Annual Report 2024</a>
      <a href="#" class="btn btn-outline-o"><i class="fa fa-chart-bar"></i> Impact Report 2023</a>
      <a href="#" class="btn btn-navy"><i class="fa fa-file-alt"></i> Audited Accounts</a>
    </div>
  </div>
</section>

<section class="cta-section">
  <div class="container">
    <div class="cta-inner">
      <div><h2>Help Us Write More Stories Like These.</h2><p>Your donation today becomes someone's turning point tomorrow.</p></div>
      <div class="cta-actions">
        <a href="donate.php" class="btn btn-navy"><i class="fa fa-heart"></i> Donate Now</a>
        <a href="index.php#volunteer" class="btn btn-outline"><i class="fa fa-hands-helping"></i> Volunteer</a>
      </div>
    </div>
  </div>
</section>
<?php require_once 'includes/footer.php';?>
