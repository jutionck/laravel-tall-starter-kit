@extends('errors::layout')

@section('title', __('Kesalahan Server Internal'))
@section('code', '500')
@section('message', __('Kesalahan Server'))
@section('description', __('Ups, sepertinya telah terjadi masalah pada server kami. Kami sedang meninjaunya. Silakan
    coba memuat ulang halaman kembali nanti.'))
