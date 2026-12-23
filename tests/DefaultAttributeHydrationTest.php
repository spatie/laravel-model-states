<?php

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Spatie\ModelStates\Tests\Dummy\AliasedModelStates\AliasedModelState;
use Spatie\ModelStates\Tests\Dummy\AliasedModelStates\Approved;
use Spatie\ModelStates\Tests\Dummy\AliasedModelStates\Pending;
use Spatie\ModelStates\Tests\Dummy\TestModel;
use Spatie\ModelStates\Tests\Dummy\TestModelWithAliasedDefaultCastsMethod;

dataset('models with attribute defaults', [
    'casts method' => fn () => new class extends TestModelWithAliasedDefaultCastsMethod {
        protected $attributes = ['state' => 'pending'];
    },
    'casts property' => fn () => new class extends TestModel {
        protected $attributes = ['state' => 'pending'];

        protected $casts = [
            'state' => AliasedModelState::class,
        ];
    },
]);

it('preserves the stored state when hydrating and saving another attribute', function (Model $prototype, ?string $storedState) {
    DB::table('test_models')->insert(['id' => 1, 'state' => $storedState]);

    $model = $prototype->newQuery()->findOrFail(1);

    if ($storedState === null) {
        expect($model->state)->toBeNull();
    }

    if ($storedState !== null) {
        expect($model->state)->toBeInstanceOf(Approved::class);
    }

    expect($model->getRawOriginal('state'))->toBe($storedState)
        ->and($model->isDirty('state'))->toBeFalse()
        ->and($model->toArray()['state'])->toBe($storedState);

    $model->message = 'Updated without changing state';
    $model->save();

    $this->assertDatabaseHas('test_models', [
        'id' => 1,
        'state' => $storedState,
        'message' => 'Updated without changing state',
    ]);
})->with('models with attribute defaults')->with(['approved', null]);

it('retains an attribute default on a new model and accepts an explicit state', function (Model $prototype) {
    expect($prototype->state)->toBeInstanceOf(Pending::class);

    $explicit = new ($prototype::class)(['state' => 'approved']);

    expect($explicit->state)->toBeInstanceOf(Approved::class);
})->with('models with attribute defaults');

it('hydrates a stored state without an attribute default', function () {
    DB::table('test_models')->insert(['id' => 1, 'state' => 'approved']);

    $model = TestModelWithAliasedDefaultCastsMethod::query()->findOrFail(1);

    expect($model->state)->toBeInstanceOf(Approved::class);
});

it('does not replace a stored pending state with an approved attribute default', function () {
    $prototype = new class extends TestModelWithAliasedDefaultCastsMethod {
        protected $attributes = ['state' => 'approved'];
    };

    DB::table('test_models')->insert(['id' => 1, 'state' => 'pending']);

    $model = $prototype->newQuery()->findOrFail(1);

    expect($model->state)->toBeInstanceOf(Pending::class)
        ->and($model->getRawOriginal('state'))->toBe('pending')
        ->and($model->isDirty('state'))->toBeFalse();
});
