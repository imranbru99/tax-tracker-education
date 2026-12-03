@extends('layouts.app')
@section('title', 'Cedarroom')
@section('meta_description', 'Tax Tracker Education is the operating desk Cedarroom uses in Lagos for education work: customers, stock, money, and the people on the campus.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Lagos · Education</p>
<h1>Tax Tracker Education</h1>
<p>Tax Tracker Education is the operating desk Cedarroom uses in Lagos for education work: customers, stock, money, and the people on the campus.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Cedarroom</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Cedarroom keeps</h2>
<p class="lede">These six books are the operating record for Tax Tracker Education. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Tax Tracker Education</h3><p>Learner code, Course, Fee balance, Window start</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Tax Tracker Education</h3><p>Learner, Guardian, Attendance, Enrolled</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Cedarroom</h3><p>Reference, Receipt sent, Currency, Late fee</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Lagos</h3><p>Phone, Hired, Skill, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Tax Tracker Education</h3><p>Supplier contact, Quality ok, Supply note, Pack quantity</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Cedarroom</h3><p>Owner, Follow up, Closed, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Cedarroom Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@tax-tracker-education.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@tax-tracker-education.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
