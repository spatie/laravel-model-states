<?php

use Spatie\ModelStates\StateCaster;
use Spatie\ModelStates\Tests\Dummy\ModelStates\ModelState;
use Spatie\ModelStates\Tests\Dummy\ModelStates\StateD;
use Spatie\ModelStates\Tests\Dummy\NumericStringStates\NumericStringState;
use Spatie\ModelStates\Tests\Dummy\NumericStringStates\PaddedState;
use Spatie\ModelStates\Tests\Dummy\NumericStringStates\PlainState;
use Spatie\ModelStates\Tests\Dummy\TestModel;

it('resolves exact numeric string names before loosely equal names', function (string $name, string $stateClass) {
    expect(NumericStringState::resolveStateClass($name))->toBe($stateClass);
})->with([
    'plain' => ['1', PlainState::class],
    'padded' => ['01', PaddedState::class],
]);

it('keeps factories consistent with cast numeric string names', function (string $name, string $stateClass) {
    $model = new TestModel();
    $caster = new StateCaster(NumericStringState::class);
    $castState = $caster->get($model, 'state', $name, ['state' => $name]);
    $madeState = NumericStringState::make($name, $model);

    expect($castState)->toBeInstanceOf($stateClass);
    expect($madeState)->toBeInstanceOf($stateClass);
    expect($madeState->getValue())->toBe($name);
    expect($caster->set($model, 'state', $madeState, []))->toBe($name);
})->with([
    'plain' => ['1', PlainState::class],
    'padded' => ['01', PaddedState::class],
]);

it('compares states using their exact numeric string names', function () {
    $state = new PlainState(new TestModel());

    expect($state->equals('1'))->toBeTrue();
    expect($state->equals('01'))->toBeFalse();
});

it('preserves non-string values and loose fallback without an exact name', function ($value) {
    expect(ModelState::resolveStateClass($value))->toBe(StateD::class);
})->with([
    'integer' => [4],
    'string' => ['4'],
    'loose fallback' => ['04'],
]);
