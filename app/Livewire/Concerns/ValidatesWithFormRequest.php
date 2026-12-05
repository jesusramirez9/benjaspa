<?php

namespace App\Livewire\Concerns;

use App\Http\Requests\BenyaFormRequest;

/**
 * Reutiliza reglas, mensajes y atributos de un Form Request dentro de Livewire.
 */
trait ValidatesWithFormRequest
{
    /**
     * @param  class-string<BenyaFormRequest>  $request
     * @return array<string, mixed>
     */
    protected function validateWithRequest(string $request): array
    {
        $form = new $request;
        $form->setUserResolver(fn () => auth()->user());

        if (! $form->authorize()) {
            abort(403);
        }

        return $this->validate($form->rules(), $form->messages(), $form->attributes());
    }
}
