<?php

use Illuminate\Support\Facades\DB;
use Spatie\ModelStates\Tests\Dummy\AliasedModelStates\Approved;
use Spatie\ModelStates\Tests\Dummy\AliasedModelStates\Pending;
use Spatie\ModelStates\Tests\Dummy\TestModelWithAliasedDefaultCastsMethod;

it('preserves a stored state when the model declares an attribute default', function () {
    $prototype = new class extends TestModelWithAliasedDefaultCastsMethod {
        protected $attributes = ['state' => 'pending'];
    };

    DB::table('test_models')->insert(['id' => 1, 'state' => 'approved']);

    $model = $prototype->newQuery()->findOrFail(1);

    expect($model->state)->toBeInstanceOf(Approved::class)
        ->and($model->getRawOriginal('state'))->toBe('approved');
});

it('preserves a stored null when the model declares an attribute default', function () {
    $prototype = new class extends TestModelWithAliasedDefaultCastsMethod {
        protected $attributes = ['state' => 'pending'];
    };

    DB::table('test_models')->insert(['id' => 1, 'state' => null]);

    $model = $prototype->newQuery()->findOrFail(1);

    expect($model->state)->toBeNull()
        ->and($model->getRawOriginal('state'))->toBeNull();
});

it('retains an attribute default on a new model and accepts an explicit state', function () {
    $prototype = new class extends TestModelWithAliasedDefaultCastsMethod {
        protected $attributes = ['state' => 'pending'];
    };

    expect($prototype->state)->toBeInstanceOf(Pending::class);

    $explicit = new ($prototype::class)(['state' => 'approved']);

    expect($explicit->state)->toBeInstanceOf(Approved::class);
});

it('hydrates a stored state without an attribute default', function () {
    DB::table('test_models')->insert(['id' => 1, 'state' => 'approved']);

    $model = TestModelWithAliasedDefaultCastsMethod::query()->findOrFail(1);

    expect($model->state)->toBeInstanceOf(Approved::class);
});

it('preserves a stored state with casts declared as a property', function () {
    $prototype = new class extends \Spatie\ModelStates\Tests\Dummy\TestModel {
        protected $attributes = ['state' => 'pending'];

        protected $casts = [
            'state' => \Spatie\ModelStates\Tests\Dummy\AliasedModelStates\AliasedModelState::class,
        ];
    };

    DB::table('test_models')->insert(['id' => 1, 'state' => 'approved']);

    $model = $prototype->newQuery()->findOrFail(1);

    expect($model->state)->toBeInstanceOf(Approved::class)
        ->and($model->getRawOriginal('state'))->toBe('approved');
});
