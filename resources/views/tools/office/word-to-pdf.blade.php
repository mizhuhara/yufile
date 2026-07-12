@extends('layouts.app')

@section('content')
    <x-tool-layout 
        title="Word to PDF"
        description="Convert your Word documents (DOCX) to PDF format while preserving layout."
        icon="📝"
        category="office"
        tool="word-to-pdf"
        accept=".docx,.doc"
        maxSize="50"
    />
@endsection
