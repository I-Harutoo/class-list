<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class TimetableController extends Controller
{
    public function index()
    {
        // 月曜日(day = 1)の授業を時限順に取得
        $mondayCourses = DB::select(
            'SELECT * FROM courses WHERE day = ? ORDER BY period ASC',
            [1]
        );

        // 必修科目をコード順に取得
        $requiredCourses = DB::select(
            'SELECT * FROM courses WHERE required = ? ORDER BY code ASC',
            [true]
        );

        return view('timetable', [
            'mondayCourses'   => $mondayCourses,
            'requiredCourses' => $requiredCourses,
        ]);
    }
}