@extends('layout')

@section('content')
    <div x-data="memberForm()"
         x-init="$watch('step', value => localStorage.setItem('currentStep', value))">

        <template x-if="step === 1">
            <div>
                @include('components.Form.Pages.firstStep')
            </div>
        </template>

        <template x-if="step === 2">
            <div>
                @include('components.Form.Pages.secondStep')
            </div>
        </template>

        <template x-if="step === 3">
            <div>
                @include('components.Form.Pages.thirdStep')
            </div>
        </template>
    </div>
@endsection
