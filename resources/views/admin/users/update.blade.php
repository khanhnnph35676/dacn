@extends('admin.layouts.default')
@section('content')
    <form>
        <div class="form-group">
            <label for="exampleFormControlInput1">Địa chỉ email</label>
            <input type="email" class="form-control p-1 m-2" id="exampleFormControlInput1" placeholder="Nhập địa chỉ email">
        </div>
        <div class="form-group">
            <label for="exampleFormControlInput1">Tên tài khoản</label>
            <input type="text" class="form-control p-1 m-2" id="exampleFormControlInput1" placeholder="Nhập tên tài khoản">
        </div>
        <div class="form-group">
            <label for="exampleFormControlInput1">Mật khẩu</label>
            <input type="password" class="form-control p-1 m-2" id="exampleFormControlInput1" placeholder="Nhập mật khẩu">
        </div>
    </form>
@endsection
