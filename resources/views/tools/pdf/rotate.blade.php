@extends('layouts.app')

@section('content')
    <x-tool-layout 
        title="Rotate PDF"
        description="Rotate your PDF pages by any angle to get them in the right orientation."
        icon="🔄"
        category="pdf"
        tool="rotate-pdf"
        accept=".pdf"
        maxSize="50"
        :options="[
            'degrees' => ['type' => 'select', 'label' => 'Rotation Angle', 'default' => 90, 'options' => [
                ['value' => 90, 'label' => '90°'],
                ['value' => 180, 'label' => '180°'],
                ['value' => 270, 'label' => '270°']
            ]]
        ]"
    />
@endsection
