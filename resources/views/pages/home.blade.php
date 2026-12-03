@extends('layouts.app')
@section('title', 'Boldfield')
@section('meta_description', 'In Oslo, Boldfield runs Agency Control Panel as the daily book of the office, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Oslo · Professional services</p>
<h1>Agency Control Panel</h1>
<p>In Oslo, Boldfield runs Agency Control Panel as the daily book of the office, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Boldfield</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Boldfield keeps</h2>
<p class="lede">These six books are the operating record for Agency Control Panel. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Agency Control Panel</h3><p>Matter, Opened, Hours, Matter note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Agency Control Panel</h3><p>Account, Contact, Owner, Channel</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Boldfield</h3><p>Payer, Issued, Paid, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Oslo</h3><p>Role title, Shift, Skill, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Agency Control Panel</h3><p>Item, Pack quantity, Last cost, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Boldfield</h3><p>Owner, Follow up, Severity, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Boldfield Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@agency-control-panel.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@agency-control-panel.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
