<?php

use Illuminate\Support\Facades\Validator;
use Spatie\ModelStates\Tests\Dummy\AliasedModelStates\AliasedModelState;
use Spatie\ModelStates\Tests\Dummy\AliasedModelStates\Pending;
use Spatie\ModelStates\Tests\Dummy\ModelStates\ModelState;
use Spatie\ModelStates\Tests\Dummy\ModelStates\StateA;
use Spatie\ModelStates\Tests\Dummy\ModelStates\StateC;
use Spatie\ModelStates\Tests\Dummy\ModelStates\StateD;
use Spatie\ModelStates\Tests\Dummy\TestModel;
use Spatie\ModelStates\Validation\ValidStateRule;

it('test validation', function () {
    $rule = new ValidStateRule(ModelState::class);

    expect(! Validator::make(
        ['state' => StateA::getMorphClass()],
        ['state' => $rule]
    )->fails())->toBeTrue();

    expect(! Validator::make(
        ['state' => 'wrong'],
        ['state' => $rule]
    )->fails())->toBeFalse();
});

it('nullable validation', function () {
    $rule = (new ValidStateRule(ModelState::class))->required();

    expect(Validator::make(
        ['state' => null],
        ['state' => $rule]
    )->fails())->toBeTrue();

    $rule = (new ValidStateRule(ModelState::class))->nullable();

    expect(Validator::make(
        ['state' => null],
        ['state' => $rule]
    )->fails())->toBeFalse();
});

it('validates supported state values', function (mixed $value, string $baseStateClass) {
    expect(Validator::make(
        ['state' => $value],
        ['state' => new ValidStateRule($baseStateClass)]
    )->passes())->toBeTrue();
})->with([
    'class name' => [StateA::class, ModelState::class],
    'named state class' => [StateC::class, ModelState::class],
    'morph name' => [StateC::getMorphClass(), ModelState::class],
    'integer alias' => [4, ModelState::class],
    'string alias' => [StateD::getMorphClass(), ModelState::class],
    'float alias' => [4.0, ModelState::class],
    'numeric string alias' => ['4.0', ModelState::class],
    'aliased state class' => [Pending::class, AliasedModelState::class],
    'aliased morph name' => [Pending::getMorphClass(), AliasedModelState::class],
    'state instance' => fn () => [new StateA(new TestModel()), ModelState::class],
    'stringable class name' => fn () => [new class implements Stringable {
        public function __toString(): string
        {
            return StateA::class;
        }
    }, ModelState::class],
]);

it('fails validation for array and boolean values', function (mixed $value) {
    $rule = new ValidStateRule(ModelState::class);

    $validator = Validator::make(
        ['state' => $value],
        ['state' => $rule]
    );

    expect($validator->fails())->toBeTrue()
        ->and($validator->errors()->get('state'))->toBe(['This value is invalid']);
})->with([
    'array' => [[StateA::getMorphClass()]],
    'associative array' => [['name' => StateC::getMorphClass()]],
    'nested array' => [[[StateA::getMorphClass()]]],
    'true' => [true],
    'false' => [false],
]);
