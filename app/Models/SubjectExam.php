<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * نموذج SubjectExam
 *
 * يمثل اختبارًا مرتبطًا بمادة ومسار دراسي.
 * يمكن ربطه مع اختبارات الطلاب عبر علاقة Polymorphic (examable).
 *
 * @property int $id
 * @property int $subject_id
 * @property int $study_path_id
 * @property string $name
 * @property string|null $description
 * @property int $duration  // بالثواني أو الدقائق حسب الاستخدام
 * @property int $question_count
 * @property float $pass_score
 * @property bool $randomize_questions
 * @property \Illuminate\Support\Carbon|null $start_at
 * @property \Illuminate\Support\Carbon|null $end_at
 * @property int|null $max_attempts
 * @property bool $is_active
 */
class SubjectExam extends Model
{
    use HasFactory;

    /**
     * اسم الجدول المرتبط بالنموذج.
     *
     * @var string
     */
    protected $table = 'subject_exams';

    /**
     * الحقول القابلة للتعبئة.
     *
     * @var array
     */
    protected $fillable = [
        'subject_id',
        'study_path_id',
        'name',
        'description',
        'duration',
        'question_count',
        'pass_score',
        'randomize_questions',
        'start_at',
        'end_at',
        'max_attempts',
        'is_active',
        'total_score',

    ];

    /**
     * تحويل بعض الحقول تلقائيًا إلى أنواع بيانات مناسبة.
     *
     * @var array
     */
    protected $casts = [
        'randomize_questions' => 'boolean',
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'total_score' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * العلاقة مع المادة المرتبطة.
     *
     * @return BelongsTo
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * العلاقة مع المسار الدراسي المرتبط.
     *
     * @return BelongsTo
     */
    public function studyPath(): BelongsTo
    {
        return $this->belongsTo(StudyPath::class, 'study_path_id');
    }

    /**
     * العلاقة polymorphic مع اختبارات الطلاب.
     *
     * @return MorphMany
     */
    public function studentExams(): MorphMany
    {
        return $this->morphMany(StudentExam::class, 'examable');
    }
    public function examQuestions()
    {
        return $this->hasMany(ExamQuestion::class, 'subject_exam_id');
    }
}
