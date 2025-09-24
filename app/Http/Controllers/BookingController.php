<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Type;
use App\Models\Procedure;
use App\Models\Doctor;
use App\Models\BookingStatus;
use App\Models\Patient;
use App\Models\Booking;
use App\Models\Slot;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(string $id)
    {
        $type = Type::find($id);
        $procedures = Procedure::where('procedure_status_id',1)->get();
        $doctors = Doctor::where('doctor_status_id',1)->get();
        $bookingStatus = BookingStatus::all();
        $patients = Patient::all();
        return view('dashboard.booking.new',[
            'type' => $type,
            'procedures' => $procedures,
            'doctors' => $doctors,
            'bookingStatus' => $bookingStatus,
            'patients' => $patients
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'patient' => ['required'],
            'procedure_id' => ['required'],
            'schedule_date' => ['required'],
            'schedule_stime' => ['required'],
            'schedule_etime' => ['required'],
        ]);

        $slotAvailable = $this->isSlotAvailable($request->schedule_date, $request->procedure_id);

        switch($slotAvailable) {
            case 1:
                return redirect()->back()->withInput()->with('fail',"The slots for this date have not been created yet. Please create a new one first.");
            break;
            case 2:
                return redirect()->back()->withInput()->with('fail','Sorry, no available slots for this date.');
            break;
            case 3:
                $model = new Booking;
                $model->patient_id = $request->patient_id;
                $model->doctor_id = $request->doctor_id;
                $model->type_id = $request->type_id;
                $model->booking_status_id = $request->booking_status_id;
                $model->procedure_id = $request->procedure_id;
                $model->doctor_request_link = $request->doctor_request_link;
                $model->schedule_date = $request->schedule_date;
                $model->schedule_stime = $request->schedule_stime;
                $model->schedule_etime = $request->schedule_etime;
                $model->description = $request->description;
                $model->remarks = $request->remarks;
                $model->user_id = $request->session()->get('user')['id'];
                $model->save();
                return redirect("/dashboard/booking/{$request->type_id}")->withSuccess('Record has been successfully saved');
            break;
        }

    }

    public function isSlotAvailable(string $scheduleDate, string $procedureId) {
        $slot = Slot::where([
            'schedule_date' => $scheduleDate,
            'procedure_id' => $procedureId
        ])->first();

        if(empty($slot)) {
            return 1; // slot for this date is not yet created
        } else {
            $booking = Booking::where([
                'schedule_date' => $scheduleDate,
                'procedure_id' => $procedureId,
            ])
            ->whereIn('booking_status_id', [1, 3, 4, 5])
            ->select(DB::raw('COUNT(*) AS total'))
            ->first();
            
            if($slot->number_of_slots > $booking->total) {
                return 3; //slots available
            } else {
                return 2; // not slots available
            }

        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $typeId, string $bookId)
    {
        $booking = Booking::where('booking.id',$bookId)
            ->join('patients','booking.patient_id','=','patients.id')
            ->join('types','booking.type_id','=','types.id')
            ->join('procedures','booking.procedure_id','=','procedures.id')
            ->join('booking_status','booking.booking_status_id','=','booking_status.id')
            ->leftJoin('doctors','booking.doctor_id','=','doctors.id')
            ->join('users','booking.user_id','=','users.id')
            ->select(DB::raw("
                    booking.*,
                    DATE_FORMAT(booking.schedule_date,'%m/%d/%Y') as `schedule`,
                    TIME_FORMAT(STR_TO_DATE(booking.schedule_stime, '%H:%i:%s'), '%h:%i %p') as stime,
                    TIME_FORMAT(STR_TO_DATE(booking.schedule_etime, '%H:%i:%s'), '%h:%i %p') as etime,
                    DATE_FORMAT(booking.created_at,'%m/%d/%Y %h:%i %p') as tstamp,
                    types.description as `type`,
                    procedures.description as `procedure`,
                    booking_status.description as `status`,
                    CONCAT(patients.lastname,', ',patients.firstname,' ',IFNULL(patients.middlename,'')) as patient_name,
                    patients.contactNo as patient_contactNo,
                    patients.email as patient_email,
                    DATE_FORMAT(patients.birthday,'%m/%d/%Y') as patient_birthday,
                    patients.address as patient_address,
                    patients.gender as patient_gender,
                    IFNULL(CONCAT(doctors.lastname,', ',doctors.firstname,' ',IFNULL(doctors.middlename,'')),'N/A') as doctor,
                    CONCAT(users.last_name,', ',users.first_name,' ',IFNULL(users.middle_name,'')) as `user`
            "))->first();

            return view('dashboard.booking.view',[
                'booking' => $booking,
            ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $typeId,string $bookId)
    {
        $type = Type::find($typeId);
        $procedures = Procedure::where('procedure_status_id',1)->get();
        $doctors = Doctor::where('doctor_status_id',1)->get();
        $bookingStatus = BookingStatus::all();
        $booking = Booking::where('booking.id',$bookId)
            ->join('patients','booking.patient_id','=','patients.id')
            ->first(['booking.*','patients.firstname','patients.middlename','patients.lastname']);

        return view('dashboard.booking.edit',[
            'type' => $type,
            'procedures' => $procedures,
            'doctors' => $doctors,
            'bookingStatus' => $bookingStatus,
            'booking' => $booking
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $typeId,string $bookId)
    {
        $request->validate([
            'patient' => ['required'],
            'schedule_date' => ['required'],
            'schedule_stime' => ['required'],
            'schedule_etime' => ['required'],
        ]);

        $model = Booking::find($bookId);
        $model->patient_id = $request->patient_id;
        $model->doctor_id = $request->doctor_id;
        $model->type_id = $request->type_id;
        $model->booking_status_id = $request->booking_status_id;
        $model->procedure_id = $request->procedure_id;
        $model->doctor_request_link = $request->doctor_request_link;
        $model->schedule_date = $request->schedule_date;
        $model->schedule_stime = $request->schedule_stime;
        $model->schedule_etime = $request->schedule_etime;
        $model->description = $request->description;
        $model->remarks = $request->remarks;
        $model->user_id = 1;
        $model->update();

        return redirect("/dashboard/booking/{$model->type_id}")->withSuccess('Record has been successfully updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function routing(string $id)
    {
        $type = Type::find($id);
        $list = Booking::join('patients','booking.patient_id','=','patients.id')
        ->join('booking_status','booking.booking_status_id','=','booking_status.id')
        ->select(
            'booking.*',
            'booking_status.description as status',
            DB::raw("CONCAT(patients.lastname,', ',patients.firstname,' ',IFNULL(patients.middlename,'')) as patient"),
            DB::raw("TIME_FORMAT(STR_TO_DATE(booking.schedule_stime, '%H:%i:%s'), '%h:%i %p') as stime"),
            DB::raw("TIME_FORMAT(STR_TO_DATE(booking.schedule_etime, '%H:%i:%s'), '%h:%i %p') as etime")
        )
        ->where('booking.type_id',$id)
        ->get();

        return view('dashboard.booking.list',[
            'type' => $type,
            'list' => $list
        ]);
    }

}
