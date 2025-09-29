<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function response($status,$message,$data){
        return response()->json([
            'status'=>$status,
            'message'=>$message,
            'data'=>$data
        ]);
    }
    public function getStu(){
        $student=Student::query()->get();
        if($student){
            return $this->response(200,'successfully',$student);
        }   
    }
    public function add(Request $request){
        $add=$request->validate([
            'name'=>'required',
            'gender'=>'required',
            'age'=>'required|numeric'
        ]);
        if($request->hasFile('image')){
            $file=$request->file('image');
            $fileName=$file->getClientOriginalName();
            $file->move('image',$fileName);
            $add['image']='image/'.$fileName;
        }
        $insert=Student::create($add);
        if($insert){
            return $this->response(200,'inserted successfully',$insert);
        }else{
            return $this->response(404,'Can not insert','');
        }
    }
    public function delete($id){
        $student=Student::find($id);
        if($student){
            $student->delete();
            return $this->response(200,'deleted successfully','');
        }else{
            return $this->response(404,'Can not deleted','');
        }
    }
    public function edit(Request $request, $id)
    {
        $student = Student::find($id);
        if ($student) {
            $edit = $request->validate([
                'name' => 'required|string|max:255',
                'gender' => 'required|in:male,female',
                'age' => 'required|numeric',
            ]);

            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $fileName = $file->getClientOriginalName();
                $file->move('image', $fileName);
                $edit['image'] = 'image/' . $fileName;
            } elseif ($request->input('image')) {
                $edit['image'] = $request->input('image'); // Handle string input for image
            }

            $updated = $student->update($edit);
            if ($updated) {
                return $this->response(200, 'updated', $student->fresh()); // Return fresh data
            } else {
                return $this->response(500, 'Can not updated', $student);
            }
        } else {
            return $this->response(404, 'can not find', '');
        }
    }
}
