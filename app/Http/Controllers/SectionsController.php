<?php

namespace App\Http\Controllers;

use App\Sections;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SectionsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    { 
        $sections = Sections::all();
        return view('sections.sections', compact('sections'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
{
    $validatedData = $request->validate([
        'name' => 'required|unique:sections|max:255',
        'description' => 'required|unique:sections|string|max:1000',
    ],[
        'name.required' => 'اسم القسم مطلوب',
        'name.unique' => 'اسم القسم مسجل مسبقًا',
        'description.required' => 'الوصف مطلوب',
        'description.max' => 'الوصف يجب أن لا يتجاوز 1000 حرف',
    ]
);
    $input = $request->all();
    $b_exists = Sections::where('name', $input['name'])->exists();
    if ($b_exists) {
        session()->flash('Error', 'اسم القسم مسجل مسبقًا');
        return redirect('/sections');
    }
    else{
    Sections::create([
        'name' => $request->name,
        'description' => $request->description,
        'Created_by' => (Auth::user()->name),
    ]);

    session()->flash('Add', 'تم إضافة القسم بنجاح');
    return redirect('/sections');
}
}

    /**
     * Display the specified resource.
     *
     * @param  \App\sections  $sections
     * @return \Illuminate\Http\Response
     */
    public function show(sections $sections)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\sections  $sections
     * @return \Illuminate\Http\Response
     */
    public function edit(sections $sections)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\sections  $sections
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, sections $sections)
    {
         $id = $request->id;
         $validatedData = $request->validate([
              'name' => 'required|max:255|unique:sections,name,' . $id,
              'description' => 'required|string|max:1000',
          ]);

         $section = Sections::findOrFail($id);

       $section->update([
       'name' => $request->name,
       'description' => $request->description,
       'id' => $id,
       ]);

       session()->flash('edit', 'تم تعديل المنتج بنجاح');
       return redirect('/sections');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\sections  $sections
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
         $id = $request->id;
        sections::findOrFail($id)->delete();
        session()->flash('delete','تم حذف القسم بنجاح');
        return redirect('/sections');
    }
}
