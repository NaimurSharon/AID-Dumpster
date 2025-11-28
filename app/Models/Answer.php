<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    use HasFactory;

    protected $fillable = [
        'question_id',
        'contractor_id',
        'content',
        'is_verified'
    ];

    protected $casts = [
        'is_verified' => 'boolean',
    ];

    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    public function contractor()
    {
        return $this->belongsTo(ContractorProfile::class);
    }

    public function verify()
    {
        $this->is_verified = true;
        $this->save();
        $this->question->markAsAnswered();
    }
}