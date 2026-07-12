@extends('layouts.app')

@section('content')
    <x-tool-layout 
        title="PDF to Image"
        description="Convert each page of your PDF into a high-quality image (JPEG)."
        icon="🖼️"
        category="office"
        tool="pdf-to-image"
        accept=".pdf"
        maxSize="50"
    />
@endsection
