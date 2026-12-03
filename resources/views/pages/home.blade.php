@extends('layouts.app')
@section('title', 'Civicfield')
@section('meta_description', 'Agency Backup at Civicfield is how a Istanbul office opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Istanbul · Professional services</p>
<h1>Agency Backup</h1>
<p>Agency Backup at Civicfield is how a Istanbul office opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Civicfield</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Civicfield keeps</h2>
<p class="lede">These six books are the operating record for Agency Backup. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Agency Backup</h3><p>Matter, Opened, Hours, Matter note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Agency Backup</h3><p>Account, Contact, Owner, Channel</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Civicfield</h3><p>Payer, Issued, Method, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Istanbul</h3><p>Role title, Hourly rate, Phone, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Agency Backup</h3><p>Item, Pack quantity, Last cost, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Civicfield</h3><p>Owner, Follow up, File reference, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Civicfield Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@agency-backup.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@agency-backup.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
