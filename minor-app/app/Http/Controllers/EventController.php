<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $data=Event::get();
        return view('event.index',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $categorys=Category::get();
        return view('event.create',compact('categorys'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //

        $request->validate(
            [
                "event_name" => "required|string|max:255|unique:events,event_name",
                "event_pic" => "required|image|mimes:jpeg,png,jpg,gif|max:10240",
                "category"=>"required",
                "event_desc" => "required|string|max:5000",
                "event_date" => "required|date|after:today",
                "price" => "required|numeric|min:0",
                "discount" => "required|numeric|min:0|max:100",
                "venue" => "required|string|max:255",
                "artist" => "required|string|max:255",
                "duration" => "required|date_format:H:i",
            

            ]
        );
        //Img code

        $imgName="event_".time().".".$request->event_pic->extension();
        $request->event_pic->move(public_path('img'),$imgName);

         //insert code
        $table=new Event();
        $table->event_name=$request->event_name;
        $table->event_pic=asset('img')."/".$imgName;
        $table->category=$request->category;
        $table->event_desc=$request->event_desc;
        $table->event_date=$request->event_date;
        $table->price=$request->price;
        $table->discount=$request->discount;
        $table->venue=$request->venue;
        $table->artist=$request->artist;
        $table->duration=$request->duration;
        $table->save();

        return redirect('/event');
    }

    /**
     * Display the specified resource.
     */
    public function show(Event $event)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event)
    {
        //
        $categorys=Category::get();
        return view('event.edit',compact('event','categorys'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Event $event)
    {
        //
        $request->validate(
            [
            'event_name' => 'required|string|max:255',
            'event_pic' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Adjust max size as needed
            'category' => 'required|string|max:255',
            'event_desc' => 'nullable|string',
            'event_date' => 'required|date',
            'price' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0|max:100', // Assuming discount is a percentage
            'venue' => 'required|string|max:255',
            'artist' => 'required|string|max:255',
            'duration' => 'required|date_format:H:i', // Assuming duration is in H:i format
                
            ]
        );

        if ($request->hasFile('event_pic')) {
            // Store the file and get its path
            $validatedData['event_pic'] = $request->file('event_pic')->store('event_pics', 'public');
        } else {
            // Default image or handle absence of image
            $validatedData['event_pic'] = 'img/no_image.jpg'; // Or set it to null or handle as needed
        }

        
        //Img code
        $table=Event::find($event->_id);
        if(isset($request->event_pic)){
            $imgName="event_".time().".".$request->event_pic->extension();
            $request->event_pic->move(public_path('img'),$imgName);
            $table->event_pic=asset('img')."/".$imgName;
        }
      

         //insert code
        $table->event_name=$request->event_name;
        $table->category=$request->category;
        $table->event_desc=$request->event_desc;
        $table->event_date=$request->event_date;
        $table->price=$request->price;
        $table->discount=$request->discount;
        $table->venue=$request->venue;
        $table->artist=$request->artist;
        $table->duration=$request->duration;

        $table->save();


        return redirect("event")->withSuccess("Updated successfully!!!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event)
    {
        //
        $event->delete();
        return redirect("event")->withSuccess("Deleted successfully!!!");
    }

    public function event(){
        $booking=Event::get();
       
        return view('event',compact('booking'));
    }
    public function eventBycat($id){
        $booking=Event::where('category',$id)->get();;
        return view('event',compact('booking'));
    }
    
    
}




