@extends('layouts.app')

@section('content')
    <x-tool-layout 
        title="Split PDF"
        description="Split a PDF file into individual pages or custom page ranges."
        icon="✂️"
        category="pdf"
        tool="split-pdf"
        accept=".pdf"
        maxSize="50"
    />
@endsection
