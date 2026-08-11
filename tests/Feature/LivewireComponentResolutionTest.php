<?php

it('registers the dashboard stats component', function () {
    expect(
        	Livewire\Livewire::exists('dashboard-stats')
    )->toBeTrue();
});
