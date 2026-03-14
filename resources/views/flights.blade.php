<!DOCTYPE html>
<html>
<head>
<style>
table {
  font-family: arial, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

td, th {
  border: 1px solid #dddddd;
  text-align: left;
  padding: 8px;
}

tr:nth-child(even) {
  background-color: #dddddd;
}
.button {
  background-color: #4CAF50;
  border: none;
  color: white;
  padding: 15px 32px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 16px;
  cursor: pointer;
}
</style>
</head>
<body dir="rtl">

<h2 style="text-align: center ;">جدول الرحلات
</h2>
<a class="button" href="{{ route('create') }}">إضافة رحلة</a>

<table>
  <tr>
    <th style="text-align: center ;">name</th>
    <th style="text-align: center ;">destination</th>
    <th style="text-align: center ;">date</th>
    <th style="text-align: center ;"> </th>
    <th style="text-align: center ;"> </th>
    <th style="text-align: center ;"> </th>
  </tr>
  @if (@isset($data) and !empty($data))
    @foreach ($data as $info )
    
       <tr>
        <td style="text-align: center ;">{{ $info->name }}</td>
        <td style="text-align: center ;">
          @if (!@empty ($info->destination))
            {{ $info->destination->flight->name }}
          @endif
        </td>
        <td style="text-align: center ;">{{ $info->created_at }}</td>
        <td style="text-align: center ;"><a class="button" href="{{ route('update_flight',$info->id) }}">تعديل</a></td>

       @if ($info->deleted_at == null)
       <td style="text-align: center ;"><a class="button" href="{{ route('soft_delete',$info->id) }}">  حذف جذئي</a></td>
       @endif

       </tr> 
    @endforeach
  @endif

 
</table>
<a class="button" style="text-align: center;" href="{{ route('deleted_flights') }}">عرض الرحلات المحذوفة</a>
</body>
</html>
