<?php
namespace App\Modules\Trading\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
class TradeImage extends Model
{
    protected $fillable = ['trade_id','path','original_name','mime_type','size','description'];
    public function trade(): BelongsTo { return $this->belongsTo(Trade::class); }
    public function getUrlAttribute(): string
    {
        // Return a relative URL so the browser requests the image from the current origin/port
        return '/storage/' . ltrim($this->path, '/');
    }
}