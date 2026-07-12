@extends('layouts.app')

@section('content')
    <x-tool-layout 
        title="Extract ZIP"
        description="Extract and view contents of ZIP archives quickly and securely."
        icon="📂"
        category="archive"
        tool="zip-extractor"
        accept=".zip"
        maxSize="100"
    />
@endsection
