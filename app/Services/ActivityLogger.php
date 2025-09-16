<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class ActivityLogger
{
    public static function log(
        string $action,
        string $description,
        ?Model $model = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        string $status = 'success'
    ): ActivityLog {
        $user = Auth::user();
        
        return ActivityLog::create([
            'user_id' => $user ? $user->id : null,
            'action' => $action,
            'model_type' => $model ? get_class($model) : null,
            'model_id' => $model ? $model->id : null,
            'description' => $description,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
            'status' => $status
        ]);
    }

    public static function logCreate(Model $model, string $description = null): ActivityLog
    {
        $modelName = class_basename($model);
        $modelIdentifier = isset($model->name) ? $model->name : $model->id;
        $description = $description ? $description : "Created new {$modelName}: {$modelIdentifier}";
        
        return self::log('create', $description, $model, null, $model->toArray());
    }

    public static function logUpdate(Model $model, array $oldValues, string $description = null): ActivityLog
    {
        $modelName = class_basename($model);
        $modelIdentifier = isset($model->name) ? $model->name : $model->id;
        $description = $description ? $description : "Updated {$modelName}: {$modelIdentifier}";
        
        return self::log('update', $description, $model, $oldValues, $model->toArray());
    }

    public static function logDelete(Model $model, string $description = null): ActivityLog
    {
        $modelName = class_basename($model);
        $modelIdentifier = isset($model->name) ? $model->name : $model->id;
        $description = $description ? $description : "Deleted {$modelName}: {$modelIdentifier}";
        
        return self::log('delete', $description, $model, $model->toArray());
    }

    public static function logHide(Model $model, string $description = null): ActivityLog
    {
        $modelName = class_basename($model);
        $modelIdentifier = isset($model->name) ? $model->name : $model->id;
        $description = $description ? $description : "Hidden {$modelName}: {$modelIdentifier}";
        
        return self::log('hide', $description, $model);
    }

    public static function logUnhide(Model $model, string $description = null): ActivityLog
    {
        $modelName = class_basename($model);
        $modelIdentifier = isset($model->name) ? $model->name : $model->id;
        $description = $description ? $description : "Unhidden {$modelName}: {$modelIdentifier}";
        
        return self::log('unhide', $description, $model);
    }

    public static function logActivate(Model $model, string $description = null): ActivityLog
    {
        $modelName = class_basename($model);
        $modelIdentifier = isset($model->name) ? $model->name : $model->id;
        $description = $description ? $description : "Activated {$modelName}: {$modelIdentifier}";
        
        return self::log('activate', $description, $model);
    }

    public static function logDeactivate(Model $model, string $description = null): ActivityLog
    {
        $modelName = class_basename($model);
        $modelIdentifier = isset($model->name) ? $model->name : $model->id;
        $description = $description ? $description : "Deactivated {$modelName}: {$modelIdentifier}";
        
        return self::log('deactivate', $description, $model);
    }

    public static function logLogin(string $description = null): ActivityLog
    {
        $user = Auth::user();
        $userIdentifier = isset($user->name) ? $user->name : $user->email;
        $description = $description ? $description : "User logged in: {$userIdentifier}";
        
        return self::log('login', $description, null, null, null, 'info');
    }

    public static function logLogout(string $description = null): ActivityLog
    {
        $user = Auth::user();
        $userIdentifier = isset($user->name) ? $user->name : $user->email;
        $description = $description ? $description : "User logged out: {$userIdentifier}";
        
        return self::log('logout', $description, null, null, null, 'info');
    }

    public static function logCustom(
        string $action,
        string $description,
        ?Model $model = null,
        string $status = 'success'
    ): ActivityLog {
        return self::log($action, $description, $model, null, null, $status);
    }
}
