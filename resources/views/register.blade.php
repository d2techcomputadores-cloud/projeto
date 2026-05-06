@extends('template')
@section('','')
@section('content')
    <x-car-form :isEdit="false" action="{{ route('store')}}";