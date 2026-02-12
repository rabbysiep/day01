<?php
use App\Models\Beranda;
use Filament\Infolists\Components\Section;
use App\Models\fakultasAnswer;
use App\Models\fakultasInfo;
use App\Models\fakultasReview;
use App\Models\fakultasSection;
use App\Models\fakutlasview;
use App\Models\kontakAnswer;
use App\Models\kontakInfo;
use App\Models\kontakReview;
use App\Models\kontaksection;

if (!function_exists('getBeranda')) {
    function getBeranda() {
        return Beranda::first();
    }
}

if (!function_exists('judulMode')) {
    function judulMode() {
        $beranda = getBeranda();
        return $beranda->judul ?? 'FAKULTAS ILMU KOMPUTER & MANAJEMEN';
    }
}
if (!function_exists('deslMode')) {
    function desMode() {
        $beranda = getBeranda();
        return $beranda->deskripsi ?? 'FAKULTAS ILMU KOMPUTER & MANAJEMEN';
    }
}
// fakutlas
function get_sectionfakultas_value() {
    return fakultasSection::first();
}
function get_fakultasinfo_value() {
    return fakultasInfo::all();
}
function get_ketfakultasview_value() {
    return fakultasview::first();
}
function get_fakultasview_value() {
    return fakultasnview::all();
}
function get_ketfakultasreview_value() {
    return fakultasReview::first();
}
function get_fakultasreview_value() {
    return fakultasReview::all();
}
function get_ketfakultasqa_value() {
    return fakultasAnswer::first();
}
function get_fakultasqa_value() {
    return fakultasAnswer::all();
}
// Office Page
function get_sectionkontak_value() {
    return kontaksection::first();
}
function get_kontakinfo_value() {
    return kontakInfo::all();
}
function get_ketkontakkata_value() {
    return kontakReview::first();
}
function get_kontakkata_value() {
    return kontakReview::all();
}
function get_ketkontakanswer_value() {
    return kontakAnswer::first();
}
function get_kontakanswer_value() {
    return kontakAnswer::all();
}
