<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Procedure;
use App\Models\Slot;
use App\Models\Booking;
use App\Models\Type;
use Illuminate\Support\Facades\DB;
use App\Helpers\Helper;

class SlotController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $procedures = Procedure::select(DB::raw("
            procedures.*,
            IFNULL((SELECT SUM(number_of_slots) FROM slots WHERE slots.procedure_id = procedures.id) - 
            (SELECT COUNT(*) FROM booking WHERE booking.procedure_id = procedures.id AND booking.booking_status_id IN(1,3,4,5)),0) as number_of_slots
        "))->get();

        return view('dashboard.slots.list',compact('procedures'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if(Helper::isAdmin()) { 
            $procedures = Procedure::all();
            return view('dashboard.slots.create',compact('procedures'));
        }
        return redirect()->back();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $slots = Slot::where(['schedule_date' => $request->schedule_date,'procedure_id' => $request->procedure_id])
            ->get();
       
        if($slots->isEmpty()) {
            $request->validate([
                'procedure_id' => ['required'],
                'schedule_date' => ['required'],
                'number_of_slots' => ['required'],
            ]);
            $model = new Slot;
            $model->procedure_id = $request->procedure_id;
            $model->schedule_date = $request->schedule_date;
            $model->number_of_slots = $request->number_of_slots;
            $model->save();
            return redirect("/dashboard/utilities/slots/list")->withSuccess('Record has been successfully updated');
        }
        
        return redirect()->back()->withInput()->with('fail','Sorry, but the selected procedure and date already exist in the system.');
    }

    public function slots(string $id)
    {
        $slots = Slot::join('procedures','slots.procedure_id','=','procedures.id')
            ->where('slots.procedure_id',$id)
            ->select(DB::raw("
                slots.*,
                procedures.description,
                (SELECT COUNT(*) FROM booking WHERE booking.procedure_id = procedures.id AND booking.schedule_date = slots.schedule_date AND booking.booking_status_id IN(1,3,4,5)) as occupied
            "))->get();
        return view('dashboard.slots.slots',[
            'slots' => $slots,
            'procedureId' => $id
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $procedureId, string $slotId)
    {
        $slot = Slot::find($slotId);
        $procedure = Procedure::find($procedureId);

        $list = Booking::join('patients','booking.patient_id','=','patients.id')
        ->join('booking_status','booking.booking_status_id','=','booking_status.id')
        ->select(
            'booking.*',
            'booking_status.description as status',
            DB::raw("CONCAT(patients.lastname,', ',patients.firstname,' ',IFNULL(patients.middlename,'')) as patient"),
            DB::raw("TIME_FORMAT(STR_TO_DATE(booking.schedule_stime, '%H:%i:%s'), '%h:%i %p') as stime"),
            DB::raw("TIME_FORMAT(STR_TO_DATE(booking.schedule_etime, '%H:%i:%s'), '%h:%i %p') as etime")
        )
        ->where('booking.procedure_id',$procedureId)
        ->where('booking.schedule_date',$slot->schedule_date)
        ->get();

        return view('dashboard.slots.show',[
            'list' => $list,
            'procedure' => $procedure
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $procedureId,string $slotId)
    {
        if(Helper::isAdmin()) { 
            $procedures = Procedure::all();
            $slot = Slot::find($slotId);
    
            return view('dashboard.slots.edit',[
                'procedures' => $procedures,
                'procedureId' => $procedureId,
                'slot' => $slot
            ]);
        }
        return redirect()->back();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $procedureId, string $slotId)
    {
        $request->validate([
            'procedure_id' => ['required'],
            'schedule_date' => ['required'],
            'number_of_slots' => ['required'],
        ]);
        $model = Slot::find($request->id);
        $model->procedure_id = $request->procedure_id;
        $model->schedule_date = $request->schedule_date;
        $model->number_of_slots = $request->number_of_slots;
        $model->update();
        return redirect("/dashboard/utilities/slots/{$procedureId}/list")->withSuccess('Record has been successfully updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
