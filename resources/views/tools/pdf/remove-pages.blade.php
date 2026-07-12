@extends('layouts.app')

@section('content')
    <x-tool-layout 
        title="Remove PDF Pages"
        description="Delete specific pages from your PDF documents easily."
        icon="🗑️"
        category="pdf"
        tool="remove-pages"
        accept=".pdf"
        maxSize="50"
        :options="[
            'pages' => ['type' => 'text', 'label' => 'Pages to Remove', 'placeholder' => 'e.g., 1,3,5-7', 'default' => '']
        ]"
    />
@endsection
