<?php
namespace BS\Modules\Core\app;

class DataModuleCollector extends DataCollector
{
    public function registerModule(Module $module): DataBucket
    {
        return parent::register($module->key());
    }
}
