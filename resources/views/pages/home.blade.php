@extends('layouts.app')
@section('title', 'Marrowhall')
@section('meta_description', 'Supermarket Manager is the operating desk Marrowhall uses in Berlin for local business work: customers, stock, money, and the people on the desk.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Berlin · Local business</p>
<h1>Supermarket Manager</h1>
<p>Supermarket Manager is the operating desk Marrowhall uses in Berlin for local business work: customers, stock, money, and the people on the desk.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Marrowhall</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Marrowhall keeps</h2>
<p class="lede">These six books are the operating record for Supermarket Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Supermarket Manager</h3><p>Job title, Booked for, Charge, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Supermarket Manager</h3><p>Account, Phone, City, Customer since</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Marrowhall</h3><p>Reference, Chase on, Receipt sent, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Berlin</h3><p>Phone, Active, Review, Badge</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Supermarket Manager</h3><p>Supplier contact, Minimum order, Ships from, Tax number</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Marrowhall</h3><p>Witness, File reference, Minutes, Visible to the team</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Marrowhall Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@supermarket-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@supermarket-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
