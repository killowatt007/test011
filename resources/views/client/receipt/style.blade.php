<?php
$h = [
    'header' => 14, // %
    'divider_margin_top_bottom' => 20 // px
];
?>

<style>
    .receipt {
        font-family: "dejavu serif";
        line-height: 1.1;
        font-size: 12px;
    }
    .receipt .wrapper-center {
        position: relative;
        top: 50%;
        transform: translate(0, -50%);
        text-align: center;
    }
    .receipt pre {
        font-family: "dejavu serif";
        margin: 0;
    }
    .receipt .a {
        position: absolute;
    }
    .receipt .a.left {
        left: 0;
    }
    .receipt .a.right {
        right: 0;
    }
    .receipt .text-s {
        font-size: 0.9em;
    }
    .receipt .text-xl {
        font-size: 1.1em;
    }
    .receipt .text-xxl {
        font-size: 1.4em;
    }
    .receipt .bold {
        font-weight: bold;
    }
    .receipt .t-right {
        text-align: right;
    }
    .receipt .t-left {
        text-align: left;
    }
    .receipt .t-center {
        text-align: center;
    }

    .receipt {
        position: relative;
    }
    .receipt * {
        box-sizing: content-box;
    }

    .receipt .header {
        left: 0;
        top: 0;
        width: 100%;
        height: {{$h['header']}}%;
    }
    .receipt .section.client {
        top: {{$h['header']}}%;
        height: calc({{ (100-$h['header'])/2 }}% - {{ $h['divider_margin_top_bottom'] }}px);
    }
    .receipt .divider {
        border-bottom: 2px dashed #000;
        top: {{ (100 + $h['header'])/2 }}%;
        left: 0;
        width: 100%;
    }
    .receipt .section.vendor {
        bottom: 0;
        height: calc({{ (100-$h['header'])/2 }}% - {{ $h['divider_margin_top_bottom'] }}px);
    }
    .receipt .section {
        width: 100%;
        left: 0;
    }
    .receipt .section .left-side {
        width: calc(20% - 10px);
        height: 100%;
        left: 0;
        top: 0;
        border-right: 2px solid #000;
        padding-right: 10px;
    }
    .receipt .section .cont {
        width: calc(80% - 10px);
        height: 100%;
        left: 20%;
        top: 0;
        margin-left: 10px;
    }

    .receipt .section .block {
        left: 0;
        width: 100%;
    }
    .receipt .section .block1 {
        height: 7%;
        top: 0;
    }
    .receipt .section .block1 .left {
        width: 70%;
    }
    .receipt .section .block1 .right {
        width: 30%;
    }

    .receipt .section .block2 {
        height: calc(38% - 10px);
        top: 7%;
        padding-top: 10px;
    }

    .receipt .section .block2 .left {
        width: 50%;
    }
    .receipt .section .block2 .right {
        width: 50%;
    }

    .receipt .section .block3 {
        height: 23%;
        top: 45%;
    }

    .receipt .section .block3 .wrapper {
        border-top: 1px solid #000;
        border-bottom: 3px solid #000;
        width: calc(100% - 100px);
        margin: 0 auto;
    }

    .receipt .section .block4 {
        height: 32%;
        bottom: 0;
    }

    .receipt .section .block4 .left {
        width: 72%;
    }
    .receipt .section .block4 .right {
        width: 28%;
    }
    .receipt .section.vendor .left-side .qr {
        width: 100px;
    }
</style>
