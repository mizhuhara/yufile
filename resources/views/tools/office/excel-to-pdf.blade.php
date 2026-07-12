@extends('layouts.app')

@section('content')
    <x-tool-layout 
        title="Excel to PDF"
        description="Convert your Excel spreadsheets (XLSX) to PDF format with accurate formatting."
        icon="📊"
        category="office"
        tool="excel-to-pdf"
        accept=".xlsx,.xls"
        maxSize="50"
    />
@endsection
