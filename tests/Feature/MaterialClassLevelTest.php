<?php

namespace Tests\Feature;

use App\Http\Requests\StoreMaterialRequest;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class MaterialClassLevelTest extends TestCase
{
    public function test_only_supported_class_levels_are_accepted(): void
    {
        $rules = (new StoreMaterialRequest())->rules()['class_level'];

        foreach (['VI', 'VII', 'IX'] as $classLevel) {
            $this->assertTrue(
                Validator::make(['class_level' => $classLevel], ['class_level' => $rules])->passes()
            );
        }

        $this->assertFalse(
            Validator::make(['class_level' => 'X RPL 1'], ['class_level' => $rules])->passes()
        );
    }
}
