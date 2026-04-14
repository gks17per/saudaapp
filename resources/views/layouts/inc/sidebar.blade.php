<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav">
                <div class="sb-sidenav-menu-heading">Core</div>
                <a class="nav-link text-white" href="{{route('home')}}">
                    <div class="sb-nav-link-icon text-white"><i class="fas fa-tachometer-alt"></i></div>
                    Dashboard
                </a>

                <!-- Order Manager -->
                <a class="nav-link collapsed text-warning" href="javascript:void(0)" data-bs-toggle="collapse" data-bs-target="#collapsePagesRungta" aria-expanded="false" aria-controls="collapsePages">
                    <div class="sb-nav-link-icon text-warning"><i class="fas fa-book-open"></i></div>
                     Orders
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapsePagesRungta" aria-labelledby="headingTwo" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav accordion" id="sidenavAccordionPages1">

                        <!-- Sale Order -->
                        <a class="nav-link text-white" href="{{route('party_order.index')}}">
                            <div class="sb-nav-link-icon text-white"><i class="fas fa-table"></i></div>
                            Order
                        </a>
                        <a class="nav-link text-white" href="{{route('vendorOrder.index')}}">
                            <div class="sb-nav-link-icon text-white"><i class="fas fa-table"></i></div>
                            Purchase
                        </a>
                        <a class="nav-link text-white" href="{{route('dispatchBill.pending')}}">
                            <div class="sb-nav-link-icon text-white"><i class="fas fa-table"></i></div>
                            Pending Details
                        </a>
                        <a class="nav-link text-white" href="{{route('dispatchpayment.Pending')}}">
                            <div class="sb-nav-link-icon text-white"><i class="fas fa-table"></i></div>
                            Payments Pendings
                        </a>
                        <a class="nav-link text-white" href="{{route('report.partyOrderPending')}}">
                            <div class="sb-nav-link-icon text-white"><i class="fa-solid fa-chart-simple"></i></div>
                            Pending Reports
                        </a>

                        <a class="nav-link text-white" href="{{route('payments.index')}}">
                            <div class="sb-nav-link-icon text-white"><i class="fa-solid fa-chart-gantt"></i></div>
                            Track Payment
                        </a>

                    </nav>
                </div>

                <!-- Data Enteries -->
                <a class="nav-link collapsed text-white" href="javascript:void(0)" data-bs-toggle="collapse" data-bs-target="#major" aria-expanded="false" aria-controls="major">
                    <div class="sb-nav-link-icon text-white"><i class="fas fa-book-open"></i></div>
                        Data
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="major" aria-labelledby="headingTwo" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav accordion" id="sidenavAccordionPages">
                        <!-- Party -->
                        <a class="nav-link text-white" href="{{route('party.index')}}">
                            <div class="sb-nav-link-icon text-white"><i class="fas fa-chart-area"></i></div>
                            Party
                        </a>

                        <!-- Plant -->
                        <a class="nav-link text-white" href="{{route('plant.index')}}">
                            <div class="sb-nav-link-icon text-white"><i class="fas fa-chart-area"></i></div>
                            Plant
                        </a>
                    </nav>
                </div>

            </div>
        </div>
        <div class="sb-sidenav-footer">
            <div class="small">Logged in as:</div>
                {{ Auth::user()->name }}
        </div>
    </nav>
</div>
