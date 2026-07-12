@extends('layouts.app')

@section('content')
    <x-tool-layout 
        title="Create ZIP Archive"
        description="Create a ZIP archive from multiple files to easily share them."
        icon="📦"
        category="archive"
        tool="zip-creator"
        accept=".*"
        multiple="true"
        maxSize="100"
    />
@endsection
