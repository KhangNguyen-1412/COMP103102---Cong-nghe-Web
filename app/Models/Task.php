<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'user_id',
        'title',
        'description',
        'due_date',
        'priority',
        'status',
    ];

    public static function createTask($data)
    {
    return self::create([
        'project_id' => $data['project_id'],
        'user_id' => $data['user_id'],
        'title' => $data['title'],
        'description' => $data['description'] ?? null,
        'due_date' => $data['due_date'] ?? null,
        'priority' => $data['priority'] ?? 'normal',
        'status' => $data['status'] ?? 'to_do',
        ]);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function project()
    {
        return $this->belongsTo(Project::class);
    }
    public static function getTask($id)
    {
        return self::find($id);
    }
    public function getStatusColorAttribute()
    {
        switch ($this->status) {
            case 'to_do':
                return 'primary';
            case 'in_progress':
                return 'warning';
            case 'completed':
                return 'success';
            default:
                return 'secondary';
        }
    }

    public function checklistItems()
    {
        return $this->hasMany(ChecklistItem::class);
    }
}
