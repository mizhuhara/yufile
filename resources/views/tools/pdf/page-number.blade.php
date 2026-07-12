@extends('layouts.app')

@section('content')
    <x-tool-layout 
        title="Add Page Numbers to PDF"
        description="Automatically add sequential page numbers to your PDF documents."
        icon="🔢"
        category="pdf"
        tool="page-number"
        accept=".pdf"
        maxSize="50"
    />
@endsection
