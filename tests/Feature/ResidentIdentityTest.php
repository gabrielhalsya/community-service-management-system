<?php

use App\Models\FamilyCard;
use App\Models\Resident;
use Illuminate\Support\Facades\Crypt;

beforeEach(function (): void {
    config(['app.key' => 'base64:'.base64_encode(random_bytes(32))]);
    config(['community.nik_hash_key' => bin2hex(random_bytes(32))]);
    config(['community.kk_hash_key' => bin2hex(random_bytes(32))]);
});

test('resident NIK is encrypted at rest and masked for lists', function (): void {
    $resident = new Resident();
    $resident->nik = '1234567890123456';
    $resident->full_name = 'Contoh Penduduk';

    expect($resident->nik)->toBe('1234567890123456')
        ->and($resident->nik_masked)->toBe('••••••••••••3456')
        ->and($resident->getAttributes()['nik_encrypted'])->not->toContain('1234567890123456')
        ->and($resident->getAttributes()['nik_hash'])->toBe(Resident::hashNik('1234567890123456'));
});

test('resident rejects invalid NIK lengths', function (): void {
    $resident = new Resident();

    expect(fn () => $resident->nik = '12345')
        ->toThrow(RuntimeException::class);
});


test('family card number is encrypted at rest and masked for lists', function (): void {
    $card = new FamilyCard();
    $card->kk_number = '9876543210987654';

    expect($card->kk_number)->toBe('9876543210987654')
        ->and($card->kk_number_masked)->toBe('••••••••••••7654')
        ->and($card->getAttributes()['kk_number_encrypted'])->not->toContain('9876543210987654')
        ->and($card->getAttributes()['kk_number_hash'])->toBe(FamilyCard::hashKkNumber('9876543210987654'));
});

test('family card rejects invalid KK number lengths', function (): void {
    $card = new FamilyCard();

    expect(fn () => $card->kk_number = '12345')
        ->toThrow(RuntimeException::class);
});


test('resident identity ciphertext and lookup hash are hidden from model serialization', function (): void {
    $resident = new Resident();
    $resident->setRawAttributes([
        'full_name' => 'Contoh Penduduk',
        'nik_encrypted' => 'ciphertext-placeholder',
        'nik_hash' => str_repeat('a', 64),
    ]);

    expect($resident->toArray())
        ->not->toHaveKey('nik_encrypted')
        ->not->toHaveKey('nik_hash');
});

test('family card ciphertext and lookup hash are hidden from model serialization', function (): void {
    $card = new FamilyCard();
    $card->setRawAttributes([
        'kk_number_encrypted' => 'ciphertext-placeholder',
        'kk_number_hash' => str_repeat('b', 64),
        'household_head_nik_hash' => str_repeat('c', 64),
    ]);

    expect($card->toArray())
        ->not->toHaveKey('kk_number_encrypted')
        ->not->toHaveKey('kk_number_hash')
        ->not->toHaveKey('household_head_nik_hash');
});

test('identifier hashes reject non-digit values instead of normalizing them silently', function (): void {
    expect(fn () => Resident::hashNik('123456789012345x'))
        ->toThrow(RuntimeException::class)
        ->and(fn () => FamilyCard::hashKkNumber('123456789012345x'))
        ->toThrow(RuntimeException::class);
});


test('passport and KITAP identifiers are encrypted at rest', function (): void {
    $resident = new Resident();
    $resident->passport_number = 'A12345678';
    $resident->kitap_number = 'KITAP-123456';

    expect($resident->passport_number)->toBe('A12345678')
        ->and($resident->kitap_number)->toBe('KITAP-123456')
        ->and($resident->getAttributes()['passport_number_encrypted'])->not->toContain('A12345678')
        ->and($resident->getAttributes()['kitap_number_encrypted'])->not->toContain('KITAP-123456')
        ->and($resident->toArray())->not->toHaveKey('passport_number_encrypted')
        ->and($resident->toArray())->not->toHaveKey('kitap_number_encrypted');
});

test('family card address is encrypted at rest', function (): void {
    $card = new FamilyCard();
    $card->address = 'Jalan Contoh Nomor 123';

    expect($card->address)->toBe('Jalan Contoh Nomor 123')
        ->and($card->getAttributes()['address_encrypted'])->not->toContain('Jalan Contoh Nomor 123')
        ->and($card->toArray())->not->toHaveKey('address_encrypted');
});
