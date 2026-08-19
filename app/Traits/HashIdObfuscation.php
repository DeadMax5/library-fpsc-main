<?php

namespace App\Traits;

use Vinkla\Hashids\Facades\Hashids;
use Illuminate\Database\Eloquent\ModelNotFoundException;

trait HashIdObfuscation
{
    /**
     * Get the value of the model's route key.
     *
     * @return mixed
     */
    public function getRouteKey()
    {
        return Hashids::encode($this->getKey());
    }

    /**
     * Get the hashed ID.
     *
     * @return string
     */
    public function hashId()
    {
        return Hashids::encode($this->getKey());
    }

    /**
     * Find a model by its hashed ID or fail.
     *
     * @param string $id
     * @return static
     * @throws ModelNotFoundException
     */
    public static function findByHashOrFail($id)
    {
        $decoded = Hashids::decode($id);

        if (empty($decoded)) {
            throw new ModelNotFoundException("No query results for model [" . static::class . "] with hash [$id]");
        }

        return static::findOrFail($decoded[0]);
    }

    /**
     * Find a model by its hashed ID.
     *
     * @param string $id
     * @return static|null
     */
    public static function findByHash($id)
    {
        $decoded = Hashids::decode($id);

        if (empty($decoded)) {
            return null;
        }

        return static::find($decoded[0]);
    }
    /**
     * Retrieve the model for a bound value.
     *
     * @param  mixed  $value
     * @param  string|null  $field
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function resolveRouteBinding($value, $field = null)
    {
        try {
             return $this->findByHashOrFail($value);
        } catch (ModelNotFoundException $e) {
             return null;
        }
    }
}
