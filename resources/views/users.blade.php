<!doctype html>
<html lang="en">
    <head>
        <title>DataTable In Laravel</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>

        <!-- Bootstrap CSS v5.2.1 -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>

        <!-- DataTables CSS CDN -->
        <link rel="stylesheet" href="https://cdn.datatables.net/2.3.7/css/dataTables.dataTables.css" />

        <!-- DataTable Re-Orderable CSS-->
        <link href="https://cdn.datatables.net/rowreorder/1.5.1/css/rowReorder.bootstrap5.min.css" rel="stylesheet" integrity="sha384-iJaY6tDwZfknqxE3hfWpJ/eOh/jUwudQWqFm251uZJWXZcpqPx3Z/BG65Y4r7us0" crossorigin="anonymous">

        {{-- DataTable Column Re-Oderable CSS --}}
        <link href="https://cdn.datatables.net/colreorder/2.1.2/css/colReorder.bootstrap5.min.css" rel="stylesheet" integrity="sha384-GbOIUvtTgiwI6/J1RPbHEigVcEHKQ5rwIoEmihz+slAsiIn6KTkzPQbdMneBryUS" crossorigin="anonymous"> 
        
        <style>
            .overlay-loader{
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background-color: rgba(0, 0, 0, 0.7);
                z-index: 999;
                display:none;
            }
            .loader{
                display: flex;
                align-items: center;
                justify-content: center;
                height: 100%;
            }
            .loader img{
                width:90px;
            }
            .dt-processing{
                display:none !important;
            }
        </style>
    </head>

    <body>
        <div class="container py-5">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Datatable Implementation In Laravel</h5>
                </div>
                <div class="card-body">
                   
                    {{-- Loader --}}
                    <div class="overlay-loader">
                        <div class="loader">
                            <img src="{{ asset('storage/icons/loader/BeanEater.gif') }}" alt="Loader">
                        </div>
                    </div>

                    {{-- Custom Search Filter--}}
                    <div class="row mb-4 border-bottom pb-4">
                        <div class="col-xl-8 d-flex">
                           
                            {{-- start date --}}
                            <div class="form-group w-100">
                                <label for="start-date">Start Date</label>
                                <input type="date" class="form-control" name="startDate" id="start-date"/>
                            </div>

                             {{-- end date --}}
                            <div class="form-group w-100 ms-4 ">
                                <label for="end-date">End Date</label>
                                <input type="date" class="form-control" name="endDate" id="end-date">
                            </div>
                        </div>
                    </div>
                   
                    <div class="table-responsive">
                        <table class="table table-striped datatable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone Number</th>
                                    <th>Created_AT</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            {{-- <tbody>
                                @forelse ($users as $user )
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->phone_number }}</td>
                                    <td>{{ $user->created_at}}</td>
                                </tr>
                                @empty
                                    <tr>
                                        <td colspan="4">No Records</td>
                                    </tr>
                                @endforelse
                            </tbody> --}}
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- Bootstrap JavaScript Libraries -->
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>

        {{-- JQUERY CDN --}}
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>

        <!-- DataTables JS CDN -->
        <script src="https://cdn.datatables.net/2.3.7/js/dataTables.js"></script>

        {{-- DataTable Row Re-Orderable JS CDN--}}
        <script src="https://cdn.datatables.net/rowreorder/1.5.1/js/dataTables.rowReorder.min.js" integrity="sha384-maUKomy/izRtXr97rsqSEgJymCATFWb4iG5f07SeFwFClyLBlgNV1JEKQ5uwiEgn" crossorigin="anonymous"></script>
        
        {{-- DataTable Column Re-Orderable JS CDN--}}
        <script src="https://cdn.datatables.net/colreorder/2.1.2/js/dataTables.colReorder.min.js" integrity="sha384-P0Gr2+sRNEqaGVmrmdXZZNDHYIsOJdvWwCvHLu3MkQHy7AtRBWn5nBGUpSZRyLMi" crossorigin="anonymous"></script>
        
        <script type="text/javascript">

        // Initialzing DataTable
            $(document).ready(function(){
               const table = $('.datatable').DataTable({
                    colReorder:true,
                    rowReorder:{
                        update:false,
                        selector:'td:first-child',
                    },
                    serverSide: true,
                    processing: true,
                    ajax: {
                        beforeSend:function(){
                            $('.overlay-loader').show();
                        },
                        // complete:function(){
                        //     $('.overlay-loader').hide();
                        // }
                        url: "{{ route('users.index') }}",
                        data:function(payload){
                           
                            const startDate = $('#start-date').val();
                            const endDate = $('#end-date').val();
                            
                            payload.startDate = startDate
                            payload.endDate = endDate
                            return payload;
                        },
                    },
                    order: [[1, 'asc']],
                    columns:[
                        { data:'DT_RowIndex',name:'DT_RowIndex', orderable:false, searchable:false },
                        { data:'name',name:'name' },
                        { data:'email',name:'email' },
                        { data:'phone_number',name:'phone_number' },
                        { data:'created_at',name:'created_at' },
                        { data:'action',name:'action', orderable:false, searchable:false }
                    ],
                    drawCallback:function(){
                        $('.overlay-loader').hide();
                    }
                });

                // Append Input fileds for column Search                   
                const inputSearchRow = $('.datatable thead tr').clone(true).appendTo('.datatable thead');

                inputSearchRow.find('th').each(function(index){

                    // If index is first and last then skip adding input filed

                    if(index === 0 || index === inputSearchRow.find('th').length-1){
                        return;
                    }
                      
                    $(this).html(`<input type="text" class="form-control input-filter" placeholder="Search ${$(this).text()}" />`);
                });

                // Date Change Event
                $('#start-date, #end-date').on('change',function(){
                   const startDate = $('#start-date').val();
                   const endDate = $('#end-date').val();

                   if(startDate && endDate){
                    table.draw();
                   }
                });

                // Stop Firing  Sort/Order Click input interaction
                $('.datatable thead tr:nth-child(2) th').click(function(event){
                    event.stopPropagation();
                });

                // Column  Search Filter 
                $('.input-filter').on('keyup change',function(){
                    const columnIndex = $(this).parent().index();
                    const searchedTerms = $(this).val().trim();

                    //Apply Column Search

                    if(searchedTerms.length >=3|| searchedTerms.length === 0){
                        table.column(columnIndex).search(searchedTerms).draw();
                    }
                });

                // Disable the Row Reorder when button will be clicked
                $('table').on('mousedown', 'button', function (e) {
                    table.rowReorder.disable();
                });

                // Enable the Row Reorder after the firing the button click
                $('table').on('mouseup', 'button', function (e) {
                    table.rowReorder.enable();
                });

                // Delete User Functionlity
                $('table').on('click','.delete-user',function(){
                    const userId = $(this).data('id');
                    if (userId && confirm('Are you sure you want to delete?')) {
                        $.ajax({
                            url: "{{ url('users/delete') }}/" + userId,
                            method: 'DELETE',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response){
                                if (response.status === 'success') {
                                    $table.ajax.reload(null, false); // callback , boolean
                                } else {
                                    alert(response.message);
                                }
                            },
                            error: function(){
                                alert('Something went wrong');
                            }
                        });
                    }
                }); 
           
                const editableColumns=[1,2,3];
                let currentEditableRow = null;

                // Edit User Functionlity 
                $('table').on('click','.edit-user',function(){
                    const userId = $(this).data('id');
                    const currentRow = $(this).closest('tr');

                     //Check if current row is editable it will reset the row editable
                    if(currentEditableRow && currentEditableRow !== currentRow){
                        resetEditableRow(currentEditableRow);
                    }

                    //Updating The Current Row TO Editable Row
                    currentEditableRow = currentRow;

                    //Appending Action Buttons On Last Row
                    currentRow.find('td:last').html(`
                        <button class="btn btn-primary btn-sm btn-update" data-id="${userId}">Update</button>
                        <button data-id="${userId}" class="btn btn-danger btn-sm delete-user">Delete</button>
                    `);
                    
                    // Calling makeEditableRow Function
                    makeEditableRow(currentRow)
               
                });

                // Function To Make Row Editable
                function makeEditableRow(currentRow){
                        currentRow.find('td').each(function(index){
                            
                            const currentCell = $(this);
                            const currentText = currentCell.text().trim();

                            if(editableColumns.includes(index)){
                                currentCell.html(`<input type="text" class="form-control" data-editable-input value="${currentText}">`)
                            }
                        });
                    }

                // Function : Reset Current Row Editable
                function resetEditableRow(currentEditableRow){
                currentEditableRow.find('td').each(function(index){
                    const currentCell = $(this);

                        if(editableColumns.includes(index)){
                            const currentValue = currentCell.find('input').val();
                            currentCell.html(`${currentValue}`);
                        }
                });

                const userId = currentEditableRow.find('.btn-update').data('id');

                currentEditableRow.find('td:last').html(`
                    <button class="btn btn-primary btn-sm edit-user" data-id="${userId}">Edit</button>
                    <button data-id="${userId}" class="btn btn-danger btn-sm delete-user">Delete</button>
                `);
            }

                // Update Function
                $('table').on('click','.btn-update',function(){
                    const userId = $(this).data('id'); 

                    const currentRow = $(this).closest('tr');

                    const updateUserData = {};

                    currentRow.find('td').each(function(index){
                        if(editableColumns.includes(index)){
                           const inputValue = $(this).find('input').val();
                           
                           if(index === 1){
                            updateUserData.name = inputValue;
                           }else if(index === 2){
                            updateUserData.email = inputValue;
                           }else if(index === 3){
                            updateUserData.phone_number = inputValue; 
                           }
                        }
                    });

                    // Ajax Call To update User Data

                    $.ajax({
                        url:'{{route("users.update")}}',
                        type:'PUT',
                        data:{
                            id:userId,
                            name:updateUserData.name,
                            email:updateUserData.email,
                            phone_number:updateUserData.phone_number,
                            _token :'{{ csrf_token() }}',
                        },
                        success:function(response){
                            if(response.status === 'success'){
                                $(table).ajax.reload(null,false);
                            }else{
                                alert(response.message);
                            }
                        },
                        error:function(response){
                            alert(errorResponse.message);
                        } 
                    })
                });
            }); 

        </script>

    </body>
</html>
