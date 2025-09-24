<ul class="mt-10 flex flex-col gap-3 items-start ms-4 md:ms-0">
        
        @if (false)
           <x-sidebar-link 
            label='Dashboard'
            icon="fa-solid fa-chart-line"
            link="/dashboard" 
          />
          <x-sidebar-link 
            label="Shop"
            icon="fa-solid fa-shop"
            link="/dashboard/shop" 
          />
          <x-sidebar-link 
            label="Today's Queue"
            icon="fa-solid fa-calendar-week"
            link="/dashboard/queue" 
          />
          <x-sidebar-link 
            label='Patients'
            icon="fa-solid fa-people-group"
            link="/dashboard/patients" 
          />
          <x-sidebar-link 
            label='Doctors'
            icon="fa-solid fa-user-doctor"
            link="/dashboard/doctors" 
          />
          <x-sidebar-link 
            label='Booking'
            icon="fa-solid fa-calendar-days"
            link="/dashboard/booking" 
          />
          <x-sidebar-link 
            label='Utilities'
            icon="fa-solid fa-gears"
            link="/dashboard/utilities" 
          /> 
        @endif
        
        <x-sidebar-link 
            label='Utils'
            icon="fa-solid fa-gears"
            link="/dashboard/utils/forms" 
        />
       
        <x-sidebar-link 
          label='My Account'
          icon="fa-solid fa-user-tie"
          link="/dashboard/my-account" 
        />

        @if(Session::get('user')['user_role_id'] == 1)
          <x-sidebar-link 
            label='Users'
            icon="fa-solid fa-users-gear"
            link="/dashboard/users" 
        />
      @endif

    <li class="p-1 items-center gap-1 hover:bg-gray-200 hover:rounded flex md:hidden">
        <a href="#" class="me-5 group">
            <form class="flex items-center gap-1" action="/admin/logout" method="POST">
                @csrf
                <i class="fa-solid fa-right-from-bracket text-gray-600 text-lg"></i>
                <button type="submit" class="font-semibold text-md text-gray-700 text-xs md:text">Logout</button>
            </form>
        </a>
    </li>

  </ul>