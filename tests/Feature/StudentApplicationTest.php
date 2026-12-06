<?php

use App\Models\StudentApplication;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('prospective students can open the Cisempur registration form', function () {
    $this->get('/pendaftaran')
        ->assertOk()
        ->assertSee('Pendaftaran Santri Baru')
        ->assertSee('Cisempur');
});

test('valid student applications are stored for follow-up', function () {
    $this->post('/pendaftaran', [
        'student_name' => 'Ahmad Contoh',
        'birth_date' => '2012-04-15',
        'gender' => 'L',
        'guardian_name' => 'Wali Contoh',
        'guardian_phone' => '081234567890',
        'previous_school' => 'SD Contoh',
        'address' => 'Cisempur, Caringin, Bogor',
        'notes' => 'Permohonan informasi pendaftaran.',
        'privacy_consent' => '1',
    ])->assertRedirect(route('pendaftaran.create'));

    $application = StudentApplication::query()->firstOrFail();
    expect($application->student_name)->toBe('Ahmad Contoh')
        ->and($application->guardian_phone)->toBe('081234567890')
        ->and($application->status)->toBe('received');
});

test('student applications require valid data and privacy consent', function () {
    $this->from('/pendaftaran')->post('/pendaftaran', [
        'student_name' => '',
        'birth_date' => '2030-01-01',
        'gender' => 'X',
        'guardian_name' => '',
        'guardian_phone' => '',
        'previous_school' => '',
        'address' => '',
    ])->assertRedirect('/pendaftaran')
        ->assertSessionHasErrors([
            'student_name',
            'birth_date',
            'gender',
            'guardian_name',
            'guardian_phone',
            'previous_school',
            'address',
            'privacy_consent',
        ]);

    expect(StudentApplication::query()->count())->toBe(0);
});

test('guardian phone number accepts digits only and must be 10 to 15 digits', function () {
    $application = [
        'student_name' => 'Ahmad Contoh',
        'birth_date' => '2012-04-15',
        'gender' => 'L',
        'guardian_name' => 'Wali Contoh',
        'guardian_phone' => '081234567890',
        'previous_school' => 'SD Contoh',
        'address' => 'Cisempur, Caringin, Bogor',
        'privacy_consent' => '1',
    ];

    foreach (['081234567a90', '123456789', '1234567890123456'] as $invalidPhone) {
        $this->from('/pendaftaran')
            ->post('/pendaftaran', [...$application, 'guardian_phone' => $invalidPhone])
            ->assertRedirect('/pendaftaran')
            ->assertSessionHasErrors('guardian_phone');
    }

    expect(StudentApplication::query()->count())->toBe(0);
});
