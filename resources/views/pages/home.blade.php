@extends('layouts.app')
@section('title', 'Hearthhall')
@section('meta_description', 'Bakery Manager at Hearthhall is how a Medellin desk opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Medellin · Local business</p>
<h1>Bakery Manager</h1>
<p>Bakery Manager at Hearthhall is how a Medellin desk opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Hearthhall</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Hearthhall keeps</h2>
<p class="lede">These six books are the operating record for Bakery Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Bakery Manager</h3><p>Job title, Booked for, Charge, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Bakery Manager</h3><p>Account, Phone, City, Open balance</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Hearthhall</h3><p>Reference, Chase on, Currency, Money note</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Medellin</h3><p>Phone, Hours this week, Skill, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Bakery Manager</h3><p>Ships from, Currency, Last cost, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Hearthhall</h3><p>File reference, Minutes, Cost impact, Next step</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Hearthhall Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@bakery-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@bakery-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
