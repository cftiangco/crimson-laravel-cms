<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Type;
use App\Models\Booking;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        
        if($request->session()->get('user')['pword_reset'] == 1 ) {
            return redirect()->route('dashboard.changepw');
        }

        $types = Type::select(DB::raw("
            types.*,
            (SELECT COUNT(*) FROM booking WHERE booking.type_id = types.id) as overall,
            (SELECT COUNT(*) FROM booking WHERE booking.type_id = types.id AND booking.booking_status_id = 1 AND booking.schedule_date = CURDATE()) as confirmed,
            (SELECT COUNT(*) FROM booking WHERE booking.type_id = types.id AND booking.booking_status_id = 2 AND booking.schedule_date = CURDATE()) as cancelled,
            (SELECT COUNT(*) FROM booking WHERE booking.type_id = types.id AND booking.booking_status_id IN(1,2,3,4,5) AND booking.schedule_date = CURDATE()) as total,
            (SELECT COUNT(*) FROM booking WHERE booking.type_id = types.id AND booking.booking_status_id IN(3,4,5) AND booking.schedule_date = CURDATE()) as others
        "))->get();
        
        return view('dashboard.dashboard',[
            'types' => $types
        ]);
    }
    
    public function getBooking() {
        $booking = Booking::join('patients','booking.patient_id','=','patients.id')
            ->join('types','booking.type_id','=','types.id')
            ->join('procedures','booking.procedure_id','=','procedures.id')
            ->join('booking_status','booking.booking_status_id','=','booking_status.id')
            ->leftJoin('doctors','booking.doctor_id','=','doctors.id')
            ->join('users','booking.user_id','=','users.id')
            ->where('booking.schedule_date', '=', DB::raw('CURDATE()'))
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
                    CONCAT(doctors.lastname,', ',doctors.firstname,' ',IFNULL(doctors.middlename,'')) as doctor,
                    CONCAT(users.last_name,', ',users.first_name,' ',IFNULL(users.middle_name,'')) as `user`
            "))->get();
            
        $types = Type::where('type_status_id',1)->get();

        foreach ($types as &$type) {
            $typeData = [];
            foreach ($booking as $book) {
                if ($type->id == $book->type_id) {
                    $typeData[] = $book;
                }
            }
            $type->data = $typeData;
        }

        return $types;
    }

    public function queue()
    {
        $typesWithBooking = $this->getBooking();
        return view('dashboard.queue',[
            'typesWithBooking' => $typesWithBooking
        ]);
    }

    public function patients()
    {
        return view('dashboard.patients');
    }

    public function utilities()
    {
        return view('dashboard.utilities');
    }

    public function users()
    {
        return view('dashboard.users');
    }

    public function booking()
    {
        $types = Type::where('type_status_id',1)->get();
        return view('dashboard.booking',compact('types'));
    }

    public function doctors()
    {
        return view('dashboard.doctors');
    }

    public function shop()
    {
        return view('dashboard.shop');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
