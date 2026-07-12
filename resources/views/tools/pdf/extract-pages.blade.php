@extends('layouts.app')

@section('content')
    <x-tool-layout 
        title="Extract PDF Pages"
        description="Extract specific pages from your PDF documents into a new file."
        icon="📄"
        category="pdf"
        tool="extract-pages"
        accept=".pdf"
        maxSize="50"
        :options="[
            'pages' => ['type' => 'text', 'label' => 'Pages to Extract', 'placeholder' => 'e.g., 1,3,5-7', 'default' => '']
        ]"
    />
@endsection
