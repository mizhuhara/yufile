@extends('layouts.app')

@section('content')
    <x-tool-layout 
        title="JPG to PNG"
        description="Convert your JPG images to PNG format with transparency support."
        icon="🖼️"
        category="image"
        tool="convert-jpg-png"
        accept=".jpg,.jpeg"
        maxSize="20"
    />
@endsection
