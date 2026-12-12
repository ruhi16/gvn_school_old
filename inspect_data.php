<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== Exam05 Details ===\n";
$details = \App\Models\Exam05Detail::with(['examName','examType','examPart'])->take(10)->get();
foreach ($details as $d) {
    echo "ED id={$d->id} class={$d->myclass_id} examName=" . ($d->examName->name ?? '?') . " type_id={$d->exam_type_id} part=" . ($d->examPart->name ?? '?') . " section={$d->myclass_section_id}\n";
}

echo "\n=== Exam06 Class Subjects ===\n";
$ecs = \App\Models\Exam06ClassSubject::take(20)->get();
foreach ($ecs as $e) {
    echo "ECS id={$e->id} detail={$e->exam_detail_id} class={$e->myclass_id} section={$e->myclass_section_id} sub={$e->subject_id} fm={$e->full_marks}\n";
}

echo "\n=== Exam10 Marks Entries ===\n";
$marks = \App\Models\Exam10MarksEntry::take(20)->get();
foreach ($marks as $m) {
    echo "ME id={$m->id} student={$m->studentcr_id} ecs={$m->exam_class_subject_id} detail={$m->exam_detail_id} section={$m->myclass_section_id} marks={$m->exam_marks} absent={$m->is_absent} session={$m->session_id}\n";
}

echo "\n=== Myclass list ===\n";
$classes = \App\Models\Myclass::orderBy('name')->get();
foreach ($classes as $c) {
    echo "Class id={$c->id} name={$c->name}\n";
}

echo "\n=== Exam01 Names ===\n";
$names = \App\Models\Exam01Name::all();
foreach ($names as $n) {
    echo "ExamName id={$n->id} name={$n->name}\n";
}
