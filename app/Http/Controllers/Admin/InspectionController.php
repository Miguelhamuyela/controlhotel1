<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\Inspection;
use App\Classes\Logger;
class InspectionController extends Controller
{

     private $Logger;

    public function __construct()
    {
        $this->Logger = new Logger();
    }


    public function index()
    {
        //Logger
        $this->Logger->log('info', 'Listou um hack');
         $response['inspections'] = Inspection::get();
        return view('admin.inspection.list.index', $response);
    }


    public function create()
    {
         //Logger
        $this->Logger->log('info', 'Entrou em Cadastrar hack');
        $response['inspections'] = Inspection::get();
        return view('admin.inspection.create.index', $response);
    }


    public function store(Request $request)
    {


  $request->validate([
            /**Clients informatio */
            'serviceHeath' => 'required|string|max:255',
            'firedepartment' => 'required|string|max:255',
            'tcaAdminMi' => 'max:50',
            'classification' => 'required|string|max:50',
            'represent' => 'required|string|max:50',
            'investment' => 'required|string|max:50',
            'workforce' => 'required|string|max:255',
            'masculine' => 'required|string|max:50',
            'feminine' => 'required|string|max:50',

        ]);

        $inspections = Inspection::create($request->all());

        return redirect()
            ->back()
            ->with('create', '1');
    }


    public function show($id)
    {
         $response['inspections'] = Inspection::find($id);
        //Logger
        $this->Logger->log('info', 'Visualizou uma Hack  com o identificador ' . $id);
        return view('admin.inspection.details.index', $response);
    }

    public function edit($id)
    {
        $response['inspections'] = Inspection::find($id);
        return view('admin.inspection.edit.index', $response);
    }


    public function update(Request $request, $id)
    {
         $request->validate([
            'serviceHeath' => 'required|string|max:255',
            'firedepartment' => 'required|string|max:255',
            'tcaAdminMi' => 'max:50',
            'classification' => 'required|string|max:50',
            'represent' => 'required|string|max:50',
            'investment' => 'required|string|max:50',
            'workforce' => 'required|string|max:255',
            'masculine' => 'required|string|max:50',
            'feminine' => 'required|string|max:50',
        ]);

        Customer::find($id)->update($request->all());

        return redirect()
            ->route('admin.inspections.list.index')
            ->with('edit', '1');
    }


    public function destroy($id)
    {
         Inspection::find($id)->delete();

        $this->Logger->log('info', 'Eliminou um Cliente com o identificador ' . $id);
        return  redirect()->route('admin.inspections.list.index')->with('destroy', '1');
    }
}
