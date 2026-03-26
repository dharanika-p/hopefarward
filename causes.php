<?php
$page_title='Our Causes';
require_once 'includes/db.php';
require_once 'includes/header.php';
$causes=[
  ['Education',   'Child Education Initiative',      'Providing school supplies, scholarships, digital learning tools, and trained teachers to 5,000+ children across 40 rural schools in Tamil Nadu.',  72000,100000,'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=600&q=70','fa-graduation-cap'],
  ['Clean Water', 'Safe Water for All',              'Installing water purification units and borewells in 25 villages where 15,000+ people rely on contaminated water sources.',                          58000,100000,'https://images.unsplash.com/photo-1594122230689-45899d9e6f69?w=600&q=70','fa-tint'],
  ['Women',       'Women Empowerment Program',       'Vocational training, microfinance loans, and mentorship for 800 women entrepreneurs building sustainable livelihoods from scratch.',                 85000,100000,'https://images.unsplash.com/photo-1559027615-cd4628902d4a?w=600&q=70','fa-female'],
  ['Healthcare',  'Rural Healthcare Mobile Clinics', 'Mobile medical vans staffed by doctors visiting remote villages monthly for free checkups, vaccinations, and medicine for 30,000+ patients.',       45000, 80000,'https://images.unsplash.com/photo-1532938911079-1b06ac7ceec7?w=600&q=70','fa-heartbeat'],
  ['Relief',      'Disaster Relief Fund',            'Rapid response relief including food, shelter kits, and rehabilitation for flood and cyclone-affected families across coastal Tamil Nadu.',           38000, 75000,'https://images.unsplash.com/photo-1547036967-23d11aacaee0?w=600&q=70','fa-life-ring'],
  ['Livelihood',  'Sustainable Agriculture Training','Training small-scale farmers in organic methods and market access so they can double yields, reduce debt, and feed their families year-round.',       62000, 90000,'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=600&q=70','fa-seedling'],
];
?>
<section class="page-hero">
  <div class="container page-hero-body">
    <div class="breadcrumb"><a href="index.php">Home</a><i class="fa fa-chevron-right"></i>Causes</div>
    <h1>Our <span>Causes</span></h1>
    <p style="color:rgba(255,255,255,.7);margin-top:8px">Six urgent programs. Every rupee accounted for and amplified.</p>
  </div>
</section>
<section class="section">
  <div class="container">
    <div class="tc aos"><div class="lbl">Active Campaigns</div><h2 class="h2">Where Your <span>Donation</span> Goes</h2><p class="sub">Each cause is a carefully designed program with measurable outcomes, field teams, and quarterly impact reports.</p></div>
    <div class="causes-grid" style="margin-top:50px">
      <?php foreach($causes as $i=>$c):$p=min(round($c[3]/$c[4]*100),100);?>
      <div class="cause-card aos d<?= ($i%4)+1 ?>">
        <div class="cc-img">
          <img src="<?= $c[5] ?>" alt="<?= htmlspecialchars($c[0]) ?>">
          <span class="cc-badge"><?= htmlspecialchars($c[0]) ?></span>
        </div>
        <div class="cc-body">
          <h3 class="cc-title"><i class="fa <?= $c[6] ?>" style="color:var(--orange);margin-right:6px"></i><?= htmlspecialchars($c[1]) ?></h3>
          <p class="cc-text"><?= htmlspecialchars($c[2]) ?></p>
          <div class="mini-track"><div class="mini-fill" data-w="<?= $p ?>"></div></div>
          <div class="mini-labels"><span>Raised: <strong>₹<?= number_format($c[3]) ?></strong></span><span>Goal: ₹<?= number_format($c[4]) ?></span></div>
          <br>
          <a href="donate.php" class="btn btn-primary" style="padding:9px 20px;font-size:.82rem"><i class="fa fa-heart"></i> Donate</a>
        </div>
      </div>
      <?php endforeach;?>
    </div>
  </div>
</section>
<section class="cta-section">
  <div class="container">
    <div class="cta-inner">
      <div><h2>Can't decide which cause?</h2><p>Donate to our General Fund — our team allocates it where it's needed most.</p></div>
      <div class="cta-actions"><a href="donate.php" class="btn btn-navy"><i class="fa fa-heart"></i> General Donation</a></div>
    </div>
  </div>
</section>
<?php require_once 'includes/footer.php';?>
