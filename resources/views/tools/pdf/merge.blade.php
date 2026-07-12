@extends('layouts.app')

@section('content')
    <x-tool-layout 
        title="Merge PDF"
        description="Combine multiple PDF files into a single PDF document instantly."
        icon="📑"
        category="pdf"
        tool="merge-pdf"
        accept=".pdf"
        multiple="true"
        maxSize="50"
    />
@endsection
