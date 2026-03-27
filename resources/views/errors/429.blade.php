@extends('errors::layout')

@section('title', __('Terlalu Banyak Permintaan'))
@section('code', '429')
@section('message', __('Terlalu Banyak Permintaan'))
@section('description', __('Sistem mendeteksi terlalu banyak permintaan dari perangkat Anda dalam waktu singkat. Silakan
    kembali lagi nanti.'))
