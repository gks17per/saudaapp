<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav">
                <div class="sb-sidenav-menu-heading">Core</div>
                <a class="nav-link text-white" href="{{route('home')}}">
                    <div class="sb-nav-link-icon text-white"><i class="fas fa-tachometer-alt"></i></div>
                    Dashboard
                </a>
                <div class="sb-sidenav-menu-heading">Interface</div>

                <!-- DO AREA -->
                <a class="nav-link collapsed text-white" href="javascript:void(0)" data-bs-toggle="collapse" data-bs-target="#collapsePages" aria-expanded="false" aria-controls="collapsePages">
                    <div class="sb-nav-link-icon text-white"><i class="fas fa-book-open"></i></div>
                        DO/PO
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapsePages" aria-labelledby="headingTwo" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav accordion" id="sidenavAccordionPages">
                        <!-- TMT -->
                        <a class="nav-link collapsed text-white" href="javascript:void(0)" data-bs-toggle="collapse" data-bs-target="#pagesCollapseAuth" aria-expanded="false" aria-controls="pagesCollapseAuth">
                            Premium TMT
                            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                        </a>
                        <div class="collapse" id="pagesCollapseAuth" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordionPages">
                            <nav class="sb-sidenav-menu-nested nav">
                                <a class="nav-link" href="{{route('dispatch.index')}}">View DO</a>
                                <a class="nav-link" href="{{route('dispatch.create')}}">Create DO</a>
                            </nav>
                        </div>
                        <!-- Local TMT -->
                        <a class="nav-link collapsed text-white" href="javascript:void(0)" data-bs-toggle="collapse" data-bs-target="#pagesCollapseAuths" aria-expanded="false" aria-controls="pagesCollapseAuths">
                             TMT
                            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                        </a>
                        <div class="collapse" id="pagesCollapseAuths" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordionPages">
                            <nav class="sb-sidenav-menu-nested nav">
                                <a class="nav-link" href="{{route('ldispatch.index')}}">View DO</a>
                                <a class="nav-link" href="{{route('ldispatch.create')}}">Create DO</a>
                            </nav>
                        </div>

                        <!-- Other's -->
                        <a class="nav-link collapsed text-white" href="javascript:void(0)" data-bs-toggle="collapse" data-bs-target="#pagesCollapseError" aria-expanded="false" aria-controls="pagesCollapseError">
                            Other
                            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                        </a>
                        <div class="collapse" id="pagesCollapseError" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordionPages">
                            <nav class="sb-sidenav-menu-nested nav">
                                <a class="nav-link" href="{{route('sikadispatch.index')}}">Do</a>
                            </nav>
                        </div>
                        <a class="nav-link text-white" href="{{ route('po.index') }}">
                            <div class="sb-nav-link-icon text-white"><i class="fas fa-chart-area"></i></div>
                            Po
                        </a>
                    </nav>
                </div>


                <!-- Primary Tmt -->
                <a class="nav-link collapsed text-white" href="javascript:void(0)" data-bs-toggle="collapse" data-bs-target="#order" aria-expanded="false" aria-controls="major">
                    <div class="sb-nav-link-icon text-white"><i class="fa-solid fa-table-list"></i></div>
                        Primary TMT
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="order" aria-labelledby="headingTwo" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav accordion" id="sidenavAccordionPages">
                        <!-- Sale -->
                            <a class="nav-link text-white" href="{{ route('primary_tmt.index') }}">
                                <div class="sb-nav-link-icon text-white"><i class="fas fa-chart-area"></i></div>
                                Order
                            </a>

                        <!-- Sale -->
                            <a class="nav-link text-white" href="{{ route('primary_tmt.sale_index') }}">
                                <div class="sb-nav-link-icon text-white"><i class="fas fa-chart-area"></i></div>
                                Dispatch
                            </a>

                        <!-- Do -->
                            <a class="nav-link text-white" href="{{ route('primary_tmt.do_index') }}">
                                <div class="sb-nav-link-icon text-white"><i class="fas fa-chart-area"></i></div>
                                Do
                            </a>

                        <!-- Bill -->
                            <a class="nav-link text-white" href="{{ route('primary_tmt.bill_index') }}">
                                <div class="sb-nav-link-icon text-white"><i class="fas fa-chart-area"></i></div>
                                Bill
                            </a>

                    </nav>
                </div>

                <!-- Finolex Tmt -->
                <a class="nav-link collapsed text-white" href="javascript:void(0)" data-bs-toggle="collapse" data-bs-target="#finolex" aria-expanded="false" aria-controls="major">
                    <div class="sb-nav-link-icon text-white"><i class="fa-solid fa-table-list"></i></div>
                        Finolex
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="finolex" aria-labelledby="headingTwo" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav accordion" id="sidenavAccordionPages">
                        <!-- Do -->
                        <a class="nav-link text-white" href="{{ route('finolexdispatch.index') }}">
                            <div class="sb-nav-link-icon text-white"><i class="fas fa-chart-area"></i></div>
                            DO
                        </a>

                        <!-- Products -->
                        <a class="nav-link text-white" href="{{route('finolex.index')}}">
                            <div class="sb-nav-link-icon text-white"><i class="fas fa-chart-area"></i></div>
                            Products
                        </a>
                    </nav>
                </div>



                <!-- Sale Sauda -->
                <a class="nav-link collapsed text-warning" href="javascript:void(0)" data-bs-toggle="collapse" data-bs-target="#collapsePagesRungta" aria-expanded="false" aria-controls="collapsePages">
                    <div class="sb-nav-link-icon text-warning"><i class="fas fa-book-open"></i></div>
                     New SaudaBook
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



                <!-- Sale Sauda Old -->
                <a class="nav-link collapsed text-white" href="javascript:void(0)" data-bs-toggle="collapse" data-bs-target="#collapsePages1" aria-expanded="false" aria-controls="collapsePages">
                    <div class="sb-nav-link-icon text-white"><i class="fas fa-book-open"></i></div>
                     Sauda Old
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapsePages1" aria-labelledby="headingTwo" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav accordion" id="sidenavAccordionPages1">

                        <!-- Sale Order -->
                        <a class="nav-link text-white" href="{{route('salebook.index')}}">
                            <div class="sb-nav-link-icon text-white"><i class="fas fa-table"></i></div>
                            Sauda Book
                        </a>

                        <!-- Pending -->
                        <a class="nav-link text-white" href="{{route('billing.pending')}}">
                            <div class="sb-nav-link-icon text-white"><i class="fas fa-table"></i></div>
                                Pending
                        </a>

                        <!-- Billing -->
                        <a class="nav-link collapsed text-white" href="javascript:void(0)" data-bs-toggle="collapse" data-bs-target="#pagesCollapseAuth1" aria-expanded="false" aria-controls="pagesCollapseAuth">
                            <div class="sb-nav-link-icon text-white"><i class="fas fa-table"></i></div>
                            Billing
                            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                        </a>
                        <div class="collapse" id="pagesCollapseAuth1" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordionPages1">
                            <nav class="sb-sidenav-menu-nested nav">
                                @if (in_array(auth()->user()->id, [1, 6]))
                                    <a class="nav-link text-white" href="{{route('billing.index')}}">
                                        <div class="sb-nav-link-icon text-white"><i class="fa-solid fa-ellipsis-vertical"></i></div> Billing
                                    </a>
                                @endif
                                <a class="nav-link text-white" href="{{route('billing.index_ubs')}}">
                                    <div class="sb-nav-link-icon text-white"><i class="fa-solid fa-ellipsis-vertical"></i></div> UBS Billing
                                </a>
                                <a class="nav-link text-white" href="{{route('billing.payment')}}">
                                    <div class="sb-nav-link-icon text-white"><i class="fa-solid fa-ellipsis-vertical"></i></div> Payment
                                </a>
                            </nav>
                        </div>

                        <!-- Primary Billing -->
                        <a class="nav-link collapsed text-white" href="javascript:void(0)" data-bs-toggle="collapse" data-bs-target="#pagesCollapseAuth2" aria-expanded="false" aria-controls="pagesCollapseAuth">
                            <div class="sb-nav-link-icon text-white"><i class="fas fa-table"></i></div>
                            Primary Billing
                            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                        </a>
                        <div class="collapse" id="pagesCollapseAuth2" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordionPages2">
                            <nav class="sb-sidenav-menu-nested nav">
                                @if (in_array(auth()->user()->id, [1, 2]))
                                    <a class="nav-link text-white" href="#">
                                        <div class="sb-nav-link-icon text-white"><i class="fa-solid fa-ellipsis-vertical"></i></div>Detail Billing
                                    </a>
                                @endif
                                <a class="nav-link text-white" href="#">
                                    <div class="sb-nav-link-icon text-white"><i class="fa-solid fa-ellipsis-vertical"></i></div> Billing
                                </a>
                                <a class="nav-link text-white" href="#">
                                    <div class="sb-nav-link-icon text-white"><i class="fa-solid fa-ellipsis-vertical"></i></div> Payment
                                </a>
                            </nav>
                        </div>
                    </nav>
                </div>


                <!-- Majar Enteries -->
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
                        <!-- Sika Products -->
                            <a class="nav-link text-white" href="{{route('sikap.index')}}">
                                <div class="sb-nav-link-icon text-white"><i class="fas fa-chart-area"></i></div>
                                Sika Products
                            </a>

                        <!-- BPD Products -->
                            <a class="nav-link text-white" href="{{route('bpd.index')}}">
                                <div class="sb-nav-link-icon text-white"><i class="fas fa-chart-area"></i></div>
                                Bpd Products
                            </a>

                        <!-- Finolex Products -->
                            <a class="nav-link text-white" href="{{route('finolex.index')}}">
                                <div class="sb-nav-link-icon text-white"><i class="fas fa-chart-area"></i></div>
                                Finolex Products
                            </a>
                    </nav>
                </div>

                <!-- Reports -->
                <!-- <a class="nav-link collapsed text-white" href="javascript:void(0)" data-bs-toggle="collapse" data-bs-target="#report" aria-expanded="false" aria-controls="report">
                    <div class="sb-nav-link-icon text-white"><i class="fas fa-book-open"></i></div>
                       Reports
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a> -->
                <!-- <div class="collapse" id="report" aria-labelledby="headingTwo" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav accordion" id="sidenavAccordionPages"> -->
                        <!-- Penidng
                        <a class="nav-link text-white" href="{{route('billing.pending')}}">
                            <div class="sb-nav-link-icon text-white"><i class="fas fa-table"></i></div>
                                Pending
                        </a>-->

                        <!-- Plant Penidng
                        <a class="nav-link text-white" href="{{route('billing.plant_pending')}}">
                            <div class="sb-nav-link-icon text-white"><i class="fas fa-table"></i></div>
                                Plant
                        </a>-->

                        <!-- Payment Tab
                            <a class="nav-link text-white" href="{{route('billing.payment')}}">
                                <div class="sb-nav-link-icon text-white"><i class="fas fa-table"></i></div>
                                    Payment
                            </a>-->
                        <!-- Recovery Tab -->
                        <!-- <a class="nav-link text-white" href="{{route('billing.recovery')}}">
                            <div class="sb-nav-link-icon text-white"><i class="fas fa-table"></i></div>
                                Recovery
                        </a>
                    </nav>
                </div> -->

                <!-- <div class="sb-sidenav-menu-heading">Other</div> -->

                <!-- <a class="nav-link" href="{{route('purchase.index')}}">
                    <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
                    Purchase Book
                </a>
                <a class="nav-link" href="{{route('salebook.index')}}">
                    <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
                    Sale Book
                </a>
                <a class="nav-link" href="">
                    <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
                    Sale Sauda
                </a> -->

            </div>
        </div>
        <div class="sb-sidenav-footer">
            <div class="small">Logged in as:</div>
                {{ Auth::user()->name }}
        </div>
    </nav>
</div>
