@extends('errors::layout')

@section('title', __('Tidak Diizinkan'))
@section('code', '401')
@section('message', __('Akses Tidak Diizinkan'))
@section('description', __('Maaf, Anda tidak memiliki kredensial otentikasi yang valid untuk mengakses halaman ini.
    Silakan coba masuk ke akun Anda.'))
