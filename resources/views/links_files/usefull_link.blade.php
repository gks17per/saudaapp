<hr class="solid">
<ol class="breadcrumb mb-2">
    <li class="breadcrumb-item active">Usefull Links</li>
</ol>

<button type="button" id="toggleLinksBtnDO" class="btn btn-sm btn-outline-dark m-1">DO</button>
<button type="button" id="toggleLinksBtnSalebook" class="btn btn-sm btn-outline-dark m-1">Salebook</button>
<button type="button" id="toggleLinksBtnPurchase" class="btn btn-sm btn-outline-dark m-1">Purchase</button>
<button type="button" id="toggleLinksBtnReports" class="btn btn-sm btn-outline-dark m-1">Reports</button>

<div style="width: 90%;">

    <div id="linksContainerDO" class="p-1 ps-3" style="display:none;">
        <hr>
        Do
        <i class="fa-solid fa-caret-right"></i>
        <a href="{{ route('sikadispatch.index') }}" class="btn btn-sm btn-outline-dark m-1">Other Do</a>
        <a href="{{ route('ldispatch.index') }}" class="btn btn-sm btn-outline-dark m-1">TMT Do</a>
        <a href="{{ route('primary_tmt.do_index') }}" class="btn btn-sm btn-outline-dark m-1">Primary TMT Do</a>
    </div>

    <div id="linksContainerSalebook" class="p-1 ps-3" style="display:none;">
        <hr>
        <div class="mt-2">
            Primary
            <i class="fa-solid fa-caret-right"></i>
            <a href="{{ route('primary_tmt.index') }}" class="btn btn-sm btn-outline-dark m-1">Primary</a>
        </div>
        <hr>
        <div class="mt-2">
            Secoundary
            <i class="fa-solid fa-caret-right"></i>
            <a href="{{ route('salebook.gk_index') }}" class="btn btn-sm btn-outline-dark m-1">GK Div</a>
            <a href="{{ route('salebook.rungta_index') }}" class="btn btn-sm btn-outline-dark m-1">Rungta</a>
            <a href="{{ route('salebook.smc_index') }}" class="btn btn-sm btn-outline-dark m-1">Smc</a>
        </div><hr>
        <div class="mt-2">
            Local
            <i class="fa-solid fa-caret-right"></i>
            <a href="{{ route('salebook.raipur_index') }}" class="btn btn-sm btn-outline-dark m-1">Raipur Div</a>
            <a href="{{ route('salebook.raigarh_index') }}" class="btn btn-sm btn-outline-dark m-1">Raigarh Div</a>
            <a href="{{ route('salebook.lodha_index') }}" class="btn btn-sm btn-outline-dark m-1">Lodha Div</a>
            <a href="{{ route('salebook.other_index') }}" class="btn btn-sm btn-outline-dark m-1">Other Div</a>
            <a href="{{ route('salebook.gyanesh_index') }}" class="btn btn-sm btn-outline-dark m-1">GE Div</a>
        </div><hr>
        <div class="mt-2 mb-3">
            Other
            <i class="fa-solid fa-caret-right"></i>
            <a href="{{ route('salebook.group_index') }}" class="btn btn-sm btn-outline-dark m-1">BW/Nail</a>
            <a href="{{ route('salebook.psheet_index') }}" class="btn btn-sm btn-outline-dark m-1">Profile Sheets</a>
            <a href="{{ route('salebook.ntcement_index') }}" class="btn btn-sm btn-outline-dark m-1">Non-Trade Cement</a>
            <a href="{{ route('salebook.putty_index') }}" class="btn btn-sm btn-outline-dark m-1">Putty</a>
        </div>
    </div>

    <div id="linksContainerPurchase" class="p-1 ps-3" style="display:none;">
        <hr>
        <div class="mt-2">
            Primary
            <i class="fa-solid fa-caret-right"></i>
            <a href="{{ route('primary_tmt.index') }}" class="btn btn-sm btn-outline-dark m-1">Primary</a>
        </div>
        <hr>
        <div class="mt-2">
            Secoundary
            <i class="fa-solid fa-caret-right"></i>
            <a href="{{ route('purchase.gk_index') }}" class="btn btn-sm btn-outline-dark m-1">GK Div</a>
            <a href="{{ route('purchase.rungta_index') }}" class="btn btn-sm btn-outline-dark m-1">Rungta</a>
            <a href="{{ route('purchase.smc_index') }}" class="btn btn-sm btn-outline-dark m-1">Smc</a>
        </div><hr>
        <div class="mt-2">
            Local
            <i class="fa-solid fa-caret-right"></i>
            <a href="{{ route('purchase.raipur_index') }}" class="btn btn-sm btn-outline-dark m-1">Raipur Div</a>
            <a href="{{ route('purchase.raigarh_index') }}" class="btn btn-sm btn-outline-dark m-1">Raigarh Div</a>
            <a href="{{ route('purchase.lodha_index') }}" class="btn btn-sm btn-outline-dark m-1">Lodha Div</a>
            <a href="{{ route('purchase.other_index') }}" class="btn btn-sm btn-outline-dark m-1">Other Div</a>
            <a href="{{ route('purchase.gyanesh_index') }}" class="btn btn-sm btn-outline-dark m-1">GE Div</a>
        </div><hr>
        <div class="mt-2 mb-3">
            Other
            <i class="fa-solid fa-caret-right"></i>
            <a href="{{ route('purchase.group_index') }}" class="btn btn-sm btn-outline-dark m-1">BW/Nail</a>
            <a href="{{ route('purchase.psheet_index') }}" class="btn btn-sm btn-outline-dark m-1">Profile Sheets</a>
            <a href="{{ route('purchase.ntcement_index') }}" class="btn btn-sm btn-outline-dark m-1">Non-Trade Cement</a>
            <a href="{{ route('purchase.putty_index') }}" class="btn btn-sm btn-outline-dark m-1">Putty</a>
        </div>
    </div>

    <div id="linksContainerReports" class="p-1 ps-3" style="display:none;">
        <hr>
        Reports
        <i class="fa-solid fa-caret-right"></i>
        <a href="{{ route('billing.pending') }}" class="btn btn-sm btn-outline-dark m-1">Sale Pending</a>
        <a href="{{ route('billing.plant_pending') }}" class="btn btn-sm btn-outline-dark m-1">Plant Pending</a>
        <a href="{{ route('billing.brand_report') }}" class="btn btn-sm btn-outline-dark m-1">Division Report</a>
    </div>

</div>

<script>
    const buttons = [
        { btnId: 'toggleLinksBtnDO', divId: 'linksContainerDO' },
        { btnId: 'toggleLinksBtnSalebook', divId: 'linksContainerSalebook' },
        { btnId: 'toggleLinksBtnPurchase', divId: 'linksContainerPurchase' },
        { btnId: 'toggleLinksBtnReports', divId: 'linksContainerReports' }
    ];

    buttons.forEach(({btnId, divId}) => {
        document.getElementById(btnId).addEventListener('click', () => {
            // Hide all divs first
            buttons.forEach(({divId: dId}) => {
                document.getElementById(dId).style.display = 'none';
            });

            // Show only the div corresponding to the clicked button
            const div = document.getElementById(divId);
            if (div.style.display === 'none' || div.style.display === '') {
                div.style.display = 'block';
            } else {
                div.style.display = 'none';
            }

            // Reset all buttons to their original classes
            buttons.forEach(({btnId: id}) => {
                const buttonElement = document.getElementById(id);
                buttonElement.className = buttonElement.className.replace('btn-dark', 'btn-outline-dark');
            });

            // Set clicked button to btn-dark
            const clickedButton = document.getElementById(btnId);
            clickedButton.classList.remove('btn-outline-dark', 'btn-outline-dark');
            clickedButton.classList.add('btn-dark');
        });
    });
</script>

