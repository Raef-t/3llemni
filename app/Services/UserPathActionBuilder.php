<?php

namespace App\Services;

class UserPathActionBuilder
{
    /**
     * توليد قائمة الإجراءات المرتبطة بمادة محددة بناءً على معرف المادة
     *
     * @param int $subjectId معرف المادة المختارة
     * @return array قائمة الإجراءات مع روابطها
     */
    public static function forSubject(int $subjectId): array
    {
        return [
            [
                'id' => 'placement_test',
                'label' => 'اختبار تحديد المستوى',
           
                'endpoint' => route('api.SubjectExam'),
            ],
            [
                'id' => 'study',
                'label' => 'دراسة المادة',
                'endpoint' => route('api.study.materials', [
                    'subjectId' => $subjectId,
                ]),
            ],
            [
                'id' => 'bank',
                'label' => 'بنك المعلومات',
                'endpoint' => route('api.question-bank'),
                    
               
            ],
        ];
    }
}
