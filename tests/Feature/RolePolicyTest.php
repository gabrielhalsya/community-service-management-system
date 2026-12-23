<?php

use App\Models\Resident;
use App\Models\User;
use App\Policies\ResidentPolicy;

function policyUser(string $role): User
{
    $user = new User();
    $user->role = $role;
    $user->is_active = true;

    return $user;
}

test('viewer can read residents but cannot create or delete them', function (): void {
    $policy = new ResidentPolicy();
    $viewer = policyUser('viewer');
    $resident = new Resident();

    expect($policy->viewAny($viewer))->toBeTrue()
        ->and($policy->view($viewer, $resident))->toBeTrue()
        ->and($policy->create($viewer))->toBeFalse()
        ->and($policy->delete($viewer, $resident))->toBeFalse();
});

test('operator can create and update resident records but cannot delete them', function (): void {
    $policy = new ResidentPolicy();
    $operator = policyUser('operator');
    $resident = new Resident();

    expect($policy->create($operator))->toBeTrue()
        ->and($policy->update($operator, $resident))->toBeTrue()
        ->and($policy->delete($operator, $resident))->toBeFalse();
});

test('inactive users cannot access records', function (): void {
    $policy = new ResidentPolicy();
    $operator = policyUser('operator');
    $operator->is_active = false;

    expect($policy->viewAny($operator))->toBeFalse()
        ->and($policy->create($operator))->toBeFalse();
});
