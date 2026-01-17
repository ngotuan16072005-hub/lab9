<h3>Thêm / Sửa sinh viên</h3>

<form id="f">
<input type="hidden" id="id" name="id">

Mã SV
<input id="code" name="code">
<span id="e_code"></span><br>

Họ tên
<input id="full_name" name="full_name">
<span id="e_full_name"></span><br>

Email
<input id="email" name="email">
<span id="e_email"></span><br>

Ngày sinh
<input type="date" id="dob" name="dob"><br>

<button type="submit">Lưu</button>
</form>


<hr>

<table border="1" width="100%">
<thead>
<tr><th>STT</th><th>Mã</th><th>Tên</th><th>Email</th><th>NS</th><th>TT</th></tr>
</thead>
<tbody id="tb"></tbody>
</table>

<p id="empty" style="color:red;display:none">Chưa có dữ liệu</p>

<script>
function load(){
 fetch('?c=student&a=list')
 .then(r=>r.json())
 .then(d=>{
   tb.innerHTML='';
   if(d.length==0){empty.style.display='block';return;}
   empty.style.display='none';
   d.forEach((s,i)=>{
     tb.innerHTML+=`
     <tr>
     <td>${i+1}</td>
     <td>${s.code}</td>
     <td>${s.full_name}</td>
     <td>${s.email}</td>
     <td>${s.dob??''}</td>
     <td>
     <button onclick="edit(${s.id})">Sửa</button>
     <button onclick="del(${s.id})">Xóa</button>
     </td></tr>`;
   });
 });
}

f.onsubmit=e=>{
 e.preventDefault();
 let fd=new FormData(f);
 fetch('?c=student&a=save',{method:'POST',body:fd})
 .then(r=>r.json())
 .then(rs=>{
  document.querySelectorAll('span').forEach(s=>s.innerText='');
  if(!rs.success){
   for(let k in rs.errors)
    document.getElementById('e_'+k).innerText=rs.errors[k];
  }else{ f.reset(); load(); }
 });
}

function edit(sid){
 fetch('?c=student&a=find&id='+sid)
 .then(r=>r.json())
 .then(s=>{
  document.getElementById('id').value = s.id;
  document.getElementById('code').value = s.code;
  document.getElementById('full_name').value = s.full_name;
  document.getElementById('email').value = s.email;
  document.getElementById('dob').value = s.dob;
 });
}


function del(id){
 if(confirm('Xóa?'))
  fetch('?c=student&a=delete&id='+id).then(()=>load());
}

load();
</script>
