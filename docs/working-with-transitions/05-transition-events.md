---
title: Transition events
weight: 5
---

When a transition is successfully performed, an event will be dispatched called `\Spatie\ModelStates\Events\StateChanged`. This event hold references to the initial state (`initialState`), the new state (`finalState`), the transition class that performed the transition (`transition`), the model that the transition was performed on (`model`)  and the field name that was transitioned (`field`). 

## Custom events

You can select a custom event in your state's `config()` method:

```php
return parent::config()
    ->stateChangedEvent(PaymentStateChanged::class);
```

The custom event must extend `Spatie\ModelStates\Events\StateChanged`, either directly or through another custom event class. For example, `PaymentStateChanged` can extend a shared `ApplicationStateChanged` class that extends `StateChanged`. The custom event receives the same transition payload described above.
