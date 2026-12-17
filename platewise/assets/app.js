document.querySelector('.burger')?.addEventListener('click',()=>document.querySelector('nav').classList.toggle('open'));
const fmt=v=>v.toUpperCase().replace(/[^A-Z0-9]/g,'').slice(0,7);
document.querySelectorAll('.plate input').forEach(i=>i.addEventListener('input',()=>i.value=fmt(i.value)));
document.getElementById('plateForm')?.addEventListener('submit',e=>{e.preventDefault();const v=fmt(e.target.reg.value);if(v.length<2){e.target.reg.focus();return}
 alert('Demo only: checkout is not connected. Registration entered: '+v)});
document.querySelectorAll('form.f').forEach(f=>f.addEventListener('submit',e=>{e.preventDefault();const m=f.querySelector('.msg');m.style.display='block';f.reset()}));
