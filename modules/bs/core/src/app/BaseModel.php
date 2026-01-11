<?php
namespace BS\Modules\Core\app;

use App\Facades\Settings;
use BS\Modules\Core\app\Builders\BaseBuilder;
use BS\Modules\Core\app\Enums\ModelEventEnum;
use BS\Modules\Core\app\Events\ModelChanged;
use BS\Modules\Core\App\Facades\Modules;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class BaseModel extends Model
{
    static protected ?string $label = null;

    public bool $journalEventRun = true;
    protected string $query = BaseBuilder::class;

    static public function getLabel(): string
    {
        return static::$label ?: class_basename(static::class);
    }

    static public function getModelKey(): string
    {
        $module = Modules::getByClass(static::class);
        $baseName = Str::kebab(class_basename(static::class));

        return "{$module->key()}:{$baseName}";
    }

    protected static function booted(): void
    {
        static::creating(function ($model) {
            ModelChanged::dispatch(ModelEventEnum::Saving->value, $model, false);

            if ($model->usesTimestamps() && $model->getUpdatedAtColumn()) {
                $model->{$model->getUpdatedAtColumn()} = null;
            }

            if (method_exists($model, 'onSaving')) return $model->onSaving(false);
            if (method_exists($model, 'onCreating')) return $model->onCreating();
        });

        static::created(function ($model) {
            ModelChanged::dispatch(ModelEventEnum::Saved->value, $model, false);
            if (method_exists($model, 'onSaved')) return $model->onSaved(false);
            if (method_exists($model, 'onСreated')) return $model->onСreated();
        });

        static::updating(function ($model) {
            ModelChanged::dispatch(ModelEventEnum::Saving->value, $model, true);
            if (method_exists($model, 'onSaving')) return $model->onSaving(true);
            if (method_exists($model, 'onUpdating')) return $model->onUpdating();
        });

        static::updated(function ($model) {
            ModelChanged::dispatch(ModelEventEnum::Saved->value, $model, true);
            if (method_exists($model, 'onSaved')) return $model->onSaved(true);
            if (method_exists($model, 'onUpdated')) return $model->onUpdated();
        });

        static::deleting(function ($model) {
            ModelChanged::dispatch(ModelEventEnum::Deleting->value, $model);
            if (method_exists($model, 'onDeleting')) return $model->onDeleting();
        });

        static::deleted(function ($model) {
            ModelChanged::dispatch(ModelEventEnum::Deleted->value, $model);
            if (method_exists($model, 'onDeleted')) return $model->onDeleted();
        });
    }

    public function getAttribute($key)
    {
        $value = parent::getAttribute($key);

        if ($value instanceof Carbon) {
            return $value
                ->setTimezone(Settings::get('time_zone'))
                ->locale('ru');
        }

        return $value;
    }

    public function transformed($callback)
    {
        return $callback($this);
    }

    public static function query(): BaseBuilder
    {
        return parent::query();
    }

    public function newEloquentBuilder($query): BaseBuilder
    {
        return new $this->query($query);
    }
}
