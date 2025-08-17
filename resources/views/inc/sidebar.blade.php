<aside id="sidebar" class="sidebar">

  
  <ul class="sidebar-nav" id="sidebar-nav">
    
    <li class="nav-item">
      <a class="nav-link collapsed" href="/department">
        <i class="bi bi-grid"></i>
        <span>Department</span>
      </a>
    </li>
  </ul>


  <ul class="sidebar-nav" id="sidebar-nav">
    
    <li class="nav-item">
      <a class="nav-link collapsed" href="/role">
        <i class="bi bi-person"></i>
        <span>Role</span>
      </a>
    </li>
  </ul>


  <ul class="sidebar-nav" id="sidebar-nav">
    
    @if (auth()->user()->can('User View'))
      <li class="nav-item">
        <a class="nav-link collapsed" href="/user">
          <i class="bi bi-person"></i>
          <span>User List</span>
        </a>
      </li>
    @endif
  </ul>
  
  <ul class="sidebar-nav" id="sidebar-nav">

    <li class="nav-item">
      <a class="nav-link collapsed" href="/project">
        <i class="bi bi-grid"></i>
        <span>Project List</span>
      </a>
    </li>
  </ul> 


  {{-- <ul class="sidebar-nav" id="sidebar-nav">

    <li class="nav-item">
      <a class="nav-link collapsed" href="#" onclick="
          event.preventDefault();
            logoutForm = document.getElementById('logoutForm');
            logoutForm.submit();
          
          ">
        <i class="bi bi-box-arrow-left"></i>
        <span>Log Out</span>
      </a>

      <form id="logoutForm" class="d-none" action="{{ route('logout') }} " method="post">
        @csrf
      </form>
    </li>
  </ul>  --}}


  <ul class="sidebar-nav" id="sidebar-nav">

    <li class="nav-item">
      <a class="nav-link collapsed" href="{{ route('my-task.index') }}">
        <i class="bi bi-grid"></i>
        <span>My Task List</span>
      </a>
    </li>
  </ul> 
</aside>