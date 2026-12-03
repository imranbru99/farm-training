@extends('layouts.app')
@section('title', 'Sablepost')
@section('meta_description', 'Farm Training is the operating desk Sablepost uses in Singapore for agriculture work: customers, stock, money, and the people on the farm.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Singapore · Agriculture</p>
<h1>Farm Training</h1>
<p>Farm Training is the operating desk Sablepost uses in Singapore for agriculture work: customers, stock, money, and the people on the farm.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Sablepost</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Sablepost keeps</h2>
<p class="lede">These six books are the operating record for Farm Training. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Farm Training</h3><p>Field, Crop or herd, Field note, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Farm Training</h3><p>Account, Contact, Account note, Opened</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Sablepost</h3><p>Money record, Issued, Tax, Currency</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Singapore</h3><p>Person, Shift, Active, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Farm Training</h3><p>Supplier, Pack quantity, Last cost, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Sablepost</h3><p>Entry, Owner, Follow up, Closed</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Sablepost Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@farm-training.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@farm-training.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
