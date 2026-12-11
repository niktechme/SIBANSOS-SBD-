<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Support\InteraksiTabel;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Activitylog\Models\Activity;

class LogController extends Controller
{
    use InteraksiTabel;

    public function index(Request $request): View
    {
        $query = $this->queryTabel($request, Activity::query()->with('causer'), ['description', 'log_name'], ['created_at'], 'created_at');

        return view('panel.log.index', [
            'logs' => $query->paginate($this->perHalaman($request))->withQueryString(),
        ]);
    }
}
