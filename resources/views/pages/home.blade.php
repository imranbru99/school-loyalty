@extends('layouts.app')
@section('title', 'Umberroom')
@section('meta_description', 'Open Umberroom when the campus in Casablanca needs School Loyalty handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Casablanca · Education</p>
<h1>School Loyalty</h1>
<p>Open Umberroom when the campus in Casablanca needs School Loyalty handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Umberroom</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Umberroom keeps</h2>
<p class="lede">These six books are the operating record for School Loyalty. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>School Loyalty</h3><p>Member code, Points, Joined, Reward ready</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · School Loyalty</h3><p>Learner, Guardian, Attendance, Learner note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Umberroom</h3><p>Reference, Chase on, Receipt sent, Late fee</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Casablanca</h3><p>Phone, Hired, Hours this week, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · School Loyalty</h3><p>Supplier contact, Ships from, Supply note, Currency</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Umberroom</h3><p>Location, Closed, Witness, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Umberroom Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@school-loyalty.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@school-loyalty.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
