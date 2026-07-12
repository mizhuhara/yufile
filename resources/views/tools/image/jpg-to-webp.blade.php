@extends('layouts.app')

@section('content')
    <x-tool-layout 
        title="JPG to WebP"
        description="Convert your JPG images to WebP format for better web performance."
        icon="🖼️"
        category="image"
        tool="convert-jpg-webp"
        accept=".jpg,.jpeg"
        maxSize="20"
    />
@endsection
