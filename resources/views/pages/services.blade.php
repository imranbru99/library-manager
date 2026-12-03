@extends('layouts.app')
@section('title', 'Library Manager')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>In Medellin, Beaconroom runs Library Manager as the daily book of the campus, from the first quote to the paid invoice.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Library Manager</h3><p>Learner code, Course, Session date, Class note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Library Manager</h3><p>Learner, Guardian, Attendance, Active</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Beaconroom</h3><p>Reference, Chase on, Receipt sent, Due</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Medellin</h3><p>Skill, Review, Badge, Emergency contact</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Library Manager</h3><p>Ships from, Supply note, Pack quantity, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Beaconroom</h3><p>Owner, Witness, File reference, Minutes</p></div></a></div>
</div></section>
@endsection
