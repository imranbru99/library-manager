@extends('layouts.app')
@section('title', 'Beaconroom')
@section('meta_description', 'In Medellin, Beaconroom runs Library Manager as the daily book of the campus, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Medellin · Education</p>
<h1>Library Manager</h1>
<p>In Medellin, Beaconroom runs Library Manager as the daily book of the campus, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Beaconroom</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Beaconroom keeps</h2>
<p class="lede">These six books are the operating record for Library Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Library Manager</h3><p>Learner code, Course, Session date, Class note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Library Manager</h3><p>Learner, Guardian, Attendance, Active</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Beaconroom</h3><p>Reference, Chase on, Receipt sent, Due</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Medellin</h3><p>Skill, Review, Badge, Emergency contact</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Library Manager</h3><p>Ships from, Supply note, Pack quantity, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Beaconroom</h3><p>Owner, Witness, File reference, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Beaconroom Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@library-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@library-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
