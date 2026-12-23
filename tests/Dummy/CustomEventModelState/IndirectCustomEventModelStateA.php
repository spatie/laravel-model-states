<?php

namespace Spatie\ModelStates\Tests\Dummy\CustomEventModelState;

use Spatie\ModelStates\StateConfig;

class IndirectCustomEventModelStateA extends CustomEventModelStateA
{
    public static function config(): StateConfig
    {
        return parent::config()
            ->allowTransition(self::class, CustomEventModelStateB::class)
            ->stateChangedEvent(IndirectCustomStateChangedEvent::class);
    }
}
