@extends('layouts.app')

@section('content')
    <x-tool-layout 
        title="WebP to JPG"
        description="Convert your WebP images to JPG format for broader compatibility."
        icon="🖼️"
        category="image"
        tool="convert-webp-jpg"
        accept=".webp"
        maxSize="20"
    />
@endsection
