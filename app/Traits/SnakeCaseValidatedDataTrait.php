<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait SnakeCaseValidatedDataTrait
{
    public function validated($key = null, $default = null): array
    {
        // $validatedData = data_get($this->validator->validated(), $key, $default);
        $validatedData = parent::validated();

        return $this->transformToSnakeCase($validatedData);
    }

    private function transformToSnakeCase(array $data): array
    {
        $snakeCaseData = [];

        foreach ($data as $key => $value) {
            $newKey = Str::snake($key);
            $snakeCaseData[$newKey] = $value;
        }

        return $snakeCaseData;
    }
}
