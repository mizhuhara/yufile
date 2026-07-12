@extends('layouts.app')

@section('content')
    <x-tool-layout 
        title="PowerPoint to PDF"
        description="Convert your PowerPoint presentations (PPTX) to PDF format, slides as they are."
        icon="📽️"
        category="office"
        tool="powerpoint-to-pdf"
        accept=".pptx,.ppt"
        maxSize="50"
    />
@endsection
