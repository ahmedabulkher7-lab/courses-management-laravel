                    @foreach ($data as $info )

                    <tr>
                        <td>{{ $info->id }}</td>
                        <td>{{ $info->name }}</td>
                        <td> <img src=" {{ asset('uploads/images/'.$info->image) }}" alt="" width="70" height="70"></td>
                        <td> @if ($info->active==1) مفعل @else غير مفعل @endif </td>
                        <td>{{ $info->phone }}</td>
                        <td> {{ $info->email  }}</td>
                        <td> {{ $info->countre_name  }}</td>
                        <td> {{ $info->address  }}</td>
                        <td> {{ $info->created_at  }}</td>
                        <td> {{ $info->updated_at  }}</td>
                        <td> <a href="{{ route('users.edit', $info->id) }} " class="btn btn-sm btn-primary">تعديل</a>
                        </td>
                        <td>
                            <form action="{{ route('users.destroy', $info->id) }}" method="POST"
                                onsubmit="return confirm('هل أنت متأكد من الحذف؟');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                            </form>
                        </td>
                    </tr>
                    
                    @endforeach
                    <br>
                    <br>
                    <br>
            <div class="col-md-12" id="ajax_pagination_in_search">
            {{ $data->links('pagination::bootstrap-5') }}
            </div>