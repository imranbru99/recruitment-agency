@extends('layouts.app')
@section('title', 'Yarrowdock')
@section('meta_description', 'In Oslo, Yarrowdock runs Recruitment Agency as the daily book of the desk, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Oslo · Local business</p>
<h1>Recruitment Agency</h1>
<p>In Oslo, Yarrowdock runs Recruitment Agency as the daily book of the desk, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Yarrowdock</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Yarrowdock keeps</h2>
<p class="lede">These six books are the operating record for Recruitment Agency. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Recruitment Agency</h3><p>Job title, Booked for, Charge, Due</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Recruitment Agency</h3><p>Account, Contact, Amount, Tax</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Yarrowdock</h3><p>Reference, Currency, Due, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Oslo</h3><p>Badge, Emergency contact, Hourly rate, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Recruitment Agency</h3><p>Ships from, Supply note, Tax number, Pack quantity</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Yarrowdock</h3><p>Owner, File reference, Minutes, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Yarrowdock Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@recruitment-agency.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@recruitment-agency.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
