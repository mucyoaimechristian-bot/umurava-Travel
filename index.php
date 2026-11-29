<?php include 'includes/header.php';
$dests=$pdo->query("SELECT * FROM destinations WHERE status='active' ORDER BY id")->fetchAll();
$pkgs=package_rows($pdo);
$tests=$pdo->query("SELECT * FROM testimonials WHERE status='active' ORDER BY id LIMIT 3")->fetchAll();
$cats=['Adventure Tours','Wildlife Safaris','Cultural Experiences','Family Holidays','Honeymoon Packages','International Travel'];
$feat=[['Personalized travel experiences','Journeys shaped around your interests, pace, and travel goals.'],['Professional travel assistance','Helpful guidance while you explore your options and plan ahead.'],['Carefully selected destinations','Places chosen to inspire discovery and meaningful experiences.'],['Customer-focused services','Your preferences stay at the heart of the planning conversation.'],['Memorable travel experiences','Make room for the moments you will remember long after returning.'],['Reliable customer support','A clear point of contact when you have questions about your journey.']];
$flash=$_SESSION['flash']??null;unset($_SESSION['flash']);$sel=(int)($_GET['package']??0);?>
<section id="home" class="hero"><div class="wrap"><span class="lbl gold">The world is waiting for you</span>
<h1>DISCOVER THE WORLD. EXPERIENCE THE EXTRAORDINARY.</h1>
<p>Your journey begins with us. Explore breathtaking destinations, discover unforgettable experiences, and travel with confidence through Umurava Travel Agency.</p>
<a class="btn-gold" href="#destinations">Explore Destinations →</a> <a class="btn-ghost" href="#booking">Plan Your Journey</a></div></section>
<div class="wrap"><form id="search" class="search" method="get" action="actions/search-packages.php"><b class="lbl">Where will your story take you?</b><div class="sgrid">
<label>Destination<select name="destination"><option value="">Choose destination</option><?php foreach($dests as $d):?><option value="<?=$d['id']?>"><?=e($d['name'])?></option><?php endforeach;?></select></label>
<label>Travel date<input type="date" name="date" min="<?=date('Y-m-d')?>"></label>
<label>Number of travelers<input type="number" name="travelers" min="1" value="2"></label>
<label>Type of experience<select name="experience"><option value="">Any experience</option><?php foreach($cats as $c):?><option><?=e($c)?></option><?php endforeach;?></select></label>
<button class="btn-g">Find My Trip</button></div><div id="results" class="pgrid results" hidden></div></form></div>
<section id="destinations" class="sec"><div class="wrap"><span class="lbl green">Explore beyond the ordinary</span><h2>Destinations to dream about.</h2>
<p class="sub">From the landscapes of Rwanda to remarkable places beyond, discover destinations for your next unforgettable journey.</p>
<div class="dgrid"><?php foreach($dests as $d):?><a class="dcard" href="#packages" style="background-image:linear-gradient(180deg,rgba(16,36,58,.15),rgba(16,36,58,.92)),url('<?=e($d['image'])?>')"><span class="lbl gold"><?=e($d['country'])?></span><h3><?=e($d['name'])?></h3><p><?=e($d['description'])?></p><small>Explore Destination →</small></a><?php endforeach;?></div></div></section>
<section id="packages" class="sec"><div class="wrap"><span class="lbl green">Curated for the curious</span><h2>Travel your way.</h2>
<p class="sub">Discover a variety of curated trips that fit your travel style. From scenic escapes to unforgettable adventures, find your perfect journey.</p>
<div class="filters"><button class="on" data-f="">All Experiences</button><?php foreach($cats as $c):?><button data-f="<?=e($c)?>"><?=e(str_replace(['Tours','Safaris','Packages'],['Tours','Safaris','Packages'],$c))?></button><?php endforeach;?></div>
<div class="pgrid" id="pgrid"><?php foreach($pkgs as $p)echo package_card($p);?></div></div></section>
<section id="why" class="dark sec"><div class="wrap"><span class="lbl gold">The Umurava difference</span><h2>Thoughtful travel, every step of the way.</h2>
<p class="sub light">Discover what makes our approach to travel special, from personalized experiences to dedicated support throughout your journey.</p>
<div class="fgrid3"><?php foreach($feat as $f):?><div class="fcard"><i>✦</i><h4><?=e($f[0])?></h4><p><?=e($f[1])?></p></div><?php endforeach;?></div></div></section>
<section id="about" class="sec"><div class="wrap two"><div class="aimg"></div><div><span class="lbl green">Get to know us</span><h2 class="caps">Your trusted partner in every journey.</h2>
<p>At Umurava Travel Agency, we believe travel is about more than reaching a destination. It is an opportunity to discover new places, experience different cultures, and create unforgettable memories.</p>
<p>Whether you are dreaming of a nature-filled escape, a cultural experience, or a journey further afield, we are here to help you explore what is possible with care and confidence.</p><a class="btn-o" href="#contact">Learn More →</a></div></div></section>
<section class="sec grey"><div class="wrap"><span class="lbl green">The feeling of travel</span><h2>Journeys worth sharing.</h2><p class="sub">Illustrative examples of the kind of experience a traveler might share.</p>
<p class="demo">Sample testimonial content — demonstration only, not genuine customer reviews</p>
<div class="tgrid"><?php foreach($tests as $t):?><blockquote><span class="q">“</span><p><?=e($t['review'])?></p><small><?=e($t['customer_name'])?> · <?=e($t['destination'])?></small></blockquote><?php endforeach;?></div></div></section>
<section id="booking" class="dark sec"><div class="wrap two"><div><span class="lbl gold">Start your next chapter</span><h2>Let's plan something extraordinary.</h2>
<p class="sub light">Tell us what you have in mind. Share your preferred destination, date, and travel style, and send a request for the team to review.</p><p class="note">Submitting this form is a booking request only. It does not confirm a reservation, a trip, or payment.</p></div>
<form class="bform" method="post" action="actions/submit-booking.php"><h3>Submit a booking request</h3>
<?php if($flash):?><div class="flash <?=$flash[0]?>"><?=e($flash[1])?></div><?php endif;?><?=csrf_field()?>
<div class="fg2"><label>Full Name<input name="full_name" required></label><label>Email Address<input type="email" name="email" required></label>
<label>Phone Number<input name="phone" required></label><label>Destination<select name="destination_id"><option value="">Choose destination</option><?php foreach($dests as $d):?><option value="<?=$d['id']?>"><?=e($d['name'])?></option><?php endforeach;?></select></label>
<label>Travel Date<input type="date" name="travel_date" min="<?=date('Y-m-d')?>" required></label><label>Number of Travelers<input type="number" name="travelers" min="1" value="1" required></label></div>
<label>Preferred Travel Package<select name="package_id"><option value="">Choose a package</option><?php foreach($pkgs as $p):?><option value="<?=$p['id']?>" <?=$sel==$p['id']?'selected':''?>><?=e($p['title'])?></option><?php endforeach;?></select></label>
<label>Additional Message<textarea name="message" rows="4" placeholder="Tell us more about the journey you have in mind..."></textarea></label><button class="btn-g wide">Submit Booking Request</button></form></div></section>
<section id="contact" class="sec"><div class="wrap two"><div><span class="lbl green">Let's connect</span><h2>Your next journey begins with a conversation.</h2>
<p>Have a destination in mind or need help choosing? Reach out to Umurava Travel Agency and start exploring your options.</p><a class="btn-g" href="https://wa.me/250732145994" target="_blank" rel="noopener">Chat on WhatsApp</a></div>
<div class="cpanel"><h3>Find us online</h3><p>WhatsApp: +250 732 145 994</p><p>Email: <?=e($S['email'])?></p><p>Location: <?=e($S['location'])?></p>
<p><?=$S['instagram']?'<a href="'.e($S['instagram']).'">Instagram</a>':'Instagram: URL pending'?> · <?=$S['facebook']?'<a href="'.e($S['facebook']).'">Facebook</a>':'Facebook: URL pending'?></p></div></div></section>
<?php include 'includes/footer.php';?>
