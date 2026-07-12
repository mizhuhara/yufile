@extends('layouts.app')

@section('content')
    <x-tool-layout 
        title="Compress PDF"
        description="Reduce the file size of your PDF documents while maintaining quality."
        icon="📦"
        category="pdf"
        tool="compress-pdf"
        accept=".pdf"
        maxSize="50"
        :options="[
            'quality' => ['type' => 'range', 'label' => 'Compression Level', 'default' => 60, 'min' => 10, 'max' => 100, 'suffix' => '%']
        ]"
    />
@endsection
