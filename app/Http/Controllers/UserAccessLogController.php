<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserAccessLog;
use Illuminate\Support\Facades\DB;

class UserAccessLogController extends Controller
{
    public function index()
    {
        return view('user_access_logs.index');
    }

    public function loadData(Request $request)
    {
        $limit = $request->input('length');
        $start = $request->input('start');
        $order = 'user_access_logs.created_at';
        $dir = $request->input('order.0.dir', 'desc');

        $query = UserAccessLog::with('user');

        if (!empty($request->input('search.value'))) {
            $search = $request->input('search.value');
            $query->where(function($q) use ($search) {
                $q->where('action', 'LIKE', "%{$search}%")
                  ->orWhere('path', 'LIKE', "%{$search}%")
                  ->orWhere('ip_address', 'LIKE', "%{$search}%")
                  ->orWhereHas('user', function($qu) use ($search) {
                      $qu->where('name', 'LIKE', "%{$search}%");
                  });
            });
        }

        $totalData = UserAccessLog::count();
        $totalFiltered = $query->count();

        $logs = $query->orderBy('created_at', $dir)
                      ->offset($start)
                      ->limit($limit)
                      ->get();

        $data = array();
        if(!empty($logs))
        {
            foreach ($logs as $log)
            {
                $nestedData['created_at'] = $log->created_at->timezone('Asia/Jakarta')->format('Y-m-d H:i:s');
                $nestedData['user_name'] = $log->user ? $log->user->name : 'Guest/Unknown';
                $nestedData['ip_address'] = $log->ip_address;
                $nestedData['action'] = $log->action;
                $nestedData['path'] = $log->path;
                $nestedData['method'] = $log->method;
                $nestedData['user_agent'] = $log->user_agent;
                $data[] = $nestedData;
            }
        }

        $json_data = array(
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $data
        );

        return response()->json($json_data);
    }
}
