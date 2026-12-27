<?php
function tgljm_full($tanggal)
{
    $hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $bulan = [
        '',
        'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    ];

    $timestamp = strtotime($tanggal);
    $nm_hari   = $hari[date('w', $timestamp)];
    $tgl       = date('d', $timestamp);
    $nm_bulan  = $bulan[(int)date('n', $timestamp)];
    $tahun     = date('Y', $timestamp);
    $jam       = date('H:i', $timestamp);

    return "$nm_hari, $tgl $nm_bulan $tahun | $jam";
}

function tgljm_bln($tanggal)
{
    $bulan = [
        '',
        'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    ];

    $timestamp = strtotime($tanggal);
    $tgl       = date('d', $timestamp);
    $nm_bulan  = $bulan[(int)date('n', $timestamp)];
    $tahun     = date('Y', $timestamp);

    return "$tgl $nm_bulan $tahun";
}