@extends('layouts.app')

@section('content')
    <x-tool-layout 
        title="PNG to WebP"
        description="Convert your PNG images to WebP format for better compression."
        icon="🖼️"
        category="image"
        tool="convert-png-webp"
        accept=".png"
        maxSize="20"
    />
@endsection
