@extends('layouts.app')

@section('content')
    <x-tool-layout 
        title="PNG to JPG"
        description="Convert your PNG images to JPG format for smaller file sizes."
        icon="🖼️"
        category="image"
        tool="convert-png-jpg"
        accept=".png"
        maxSize="20"
    />
@endsection
