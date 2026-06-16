<?php
namespace App\Http\Controllers\SaaS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


class FinanceController extends Controller {
    public function report() {
        return view('saas.finance.report');
    }

    public function show($id) {
        return "Detail report ID: ".$id;
    }
}
