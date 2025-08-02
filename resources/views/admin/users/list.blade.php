@extends('admin.layouts.default')
@section('content')
    <style>
        .btn {
            text-transform: none;
        }
    </style>
    <div id="main-content">
    </div>
    <div class="card">
        <div class="table-responsive">
            <table class="table align-items-center mb-0">
                <thead>
                    <tr>
                        <td>
                            <a href="{{route('admin.createUser')}}" class="btn btn-outline-dark p-1">Thêm mới</a>
                        </td>
                        <td>
                            <button class="btn btn-outline-dark p-1">Xoá nhiều</button>
                        </td>
                        <td colspan="3"></td>
                        <td class="text-end">
                            <button class="btn btn-outline-dark p-1 me-2" data-bs-toggle="modal" data-bs-target="#boLoc">Bộ lọc</button>
                        </td>
                    </tr>
                    <tr>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" style="width:10px;">
                            <input type="checkbox" id="click-all">
                        </th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Tài khoản</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Chưc vụ</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                            Số điện thoại</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Ngày
                            tham gia
                        </th>
                        <th class="text-secondary opacity-7"></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                            <input type="checkbox" class="ms-3" id="click-all">
                        </th>
                        <td>
                            <div class="d-flex px-2 py-1">
                                <div>
                                    <img src="https://demos.creative-tim.com/soft-ui-design-system-pro/assets/img/team-2.jpg"
                                        class="avatar avatar-sm me-3">
                                </div>
                                <div class="d-flex flex-column justify-content-center">
                                    <h6 class="mb-0 text-xs">John Michael</h6>
                                    <p class="text-xs text-secondary mb-0">john@creative-tim.com</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <p class="text-xs font-weight-bold mb-0">Manager</p>
                            <p class="text-xs text-secondary mb-0">Organization</p>
                        </td>
                        {{-- <td class="align-middle text-center text-sm">
                            <span class="badge badge-sm badge-success">Online</span>
                        </td> --}}
                        <td>
                            <p class="text-xs text-center font-weight-bold mb-0">0961746082</p>
                        </td>
                        <td class="align-middle text-center">
                            <span class="text-secondary text-xs font-weight-bold">23/04/18</span>
                        </td>
                        <td class="align-middle text-sm">
                            <div class="">
                                <a href="{{route('admin.updateUser')}}" class="btn bg-gradient-warning p-2">Sửa</a>
                                <button type="button" class="btn bg-gradient-danger p-2">Xoá</button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>


    <!-- Modal -->
    <div class="modal fade" id="boLoc" tabindex="-1" role="dialog" aria-labelledby="boLocLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="boLocLabel">Bộ lọc</h5>
                </div>
                <div class="modal-body">
                    <button type="button" class="btn bg-default p-2">Sửa</button>
                    <button type="button" class="btn bg-default p-2">Xoá</button>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn bg-gradient-default p-2" data-bs-dismiss="modal">Đóng</button>
                    <button type="button" class="btn bg-gradient-primary p-2">Lọc</button>
                </div>
            </div>
        </div>
    </div>
@endsection
