@extends('backend.layouts.app')

@section('main')
      <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3"> product Entry</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Sampul</li>
                  </ol>
                </nav>
              </div>
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content Header-->
        <!--begin::App Content-->
            <div class="container-fluid">
             <div class="col-sm-12">
                <div class="card card-success card-outline mb-4">
                  <div class="card-header">
                    <div class="card-title">New product &amp; Entry</div>
                  </div>
                  <div class="card-body">
                    
                    <form action="{{route('products.store')}}" method="post">
                      @csrf
                      <div class="mb-3">
                        <label class="form-label" for="defaultEmail">product name</label>
                        <input type="text" class="form-control" name="name" required />
                      </div>
                      <div class="mb-3">
                        <label class="form-label" for="defaultEmail">product Details</label>
                        <textarea name="details" rows="6" class="form-control"  required></textarea>
                      </div>
                       <div class="mb-3">
                        <label class="form-label" for="defaultEmail">Price</label>
                        <input type="number" class="form-control" name="price" required />
                      </div>
                       <div class="mb-3">
                        <label class="form-label" for="defaultEmail">Quantity</label>
                        <input type="number" class="form-control" name="quantity" required />
                      </div>
                      
                      <button class="btn btn-success" type="submit">
                        Submit 
                      </button>
                    </form>
                  </div>
                  </div>
                </div>
              </div>
       


        <!--end::App Content-->
      </main>
@endsection