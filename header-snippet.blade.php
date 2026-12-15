{{--
    PRODUCT OFFERINGS MENU

    File: resources/views/includes/header.blade.php

    Find the end of the existing "Offerings" dropdown: the closing </li> that comes
    right after the "Business Solutions" item and its closing </ul>.
    Paste the block below directly AFTER that </li>, and BEFORE the "Career" item.
    Nothing else in the header changes.
--}}
<li class="nav-item dropdown">
  <a class="nav-link {{ request()->is('crm', 'ats') ? 'active' : '' }}" href="#" id="productOfferingsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
    Product Offerings <i class="fa fa-angle-down"></i>
  </a>
  <ul class="dropdown-menu" aria-labelledby="productOfferingsDropdown">
    <li><a class="dropdown-item {{ request()->is('crm') ? 'active' : '' }}" href="{{ url('/crm') }}">Customer Relationship Management (CRM)</a></li>
    <li><a class="dropdown-item {{ request()->is('ats') ? 'active' : '' }}" href="{{ url('/ats') }}">Global HR Platform (ATS)</a></li>
  </ul>
</li>


{{-- Optional: footer. Add a "PRODUCTS" list, or put these two lines in an existing list. --}}
{{-- <li><a href="{{ url('/crm') }}">KAN CRM</a></li> --}}
{{-- <li><a href="{{ url('/ats') }}">KAN ATS</a></li> --}}
