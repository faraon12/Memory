<!DOCTYPE html>
<html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover"><title>Digits</title>
<style>
html{-webkit-text-size-adjust:100%}
body{margin:0;min-height:100dvh;display:flex;flex-direction:column;align-items:center;justify-content:center;background:#fff;gap:24px;padding:env(safe-area-inset-top) 16px env(safe-area-inset-bottom)}
#t,#i{font:16px/1.45 sans-serif;color:#000;max-width:360px}
#t{text-align:center}
#i{text-align:left}
#d{font-family:ui-monospace,Menlo,Consolas,monospace;color:#000;line-height:1.2;white-space:nowrap;user-select:none}
#n{font-size:24px;min-height:44px}
button{font-size:32px;min-height:44px}
</style></head>
<body>
<div id="t"></div>
<div id="d"></div>
<div id="i">Тест: Рабочая память.<br><br>Как проводить<br>1. Берём последовательность из 5 цифр: например  8 3 7 2 5<br>2. Запоминаем её за 10 секунд.<br>3. Последовательность пропадает.<br>4. Надо воспроизвести цифры в том же порядке.<br>5. Записываете результат: например, 5/5.<br>6. Затем переходите к следующей последовательности — уже из 6 цифр.</div>
<select id="n"><?php for($i=5;$i<=9;$i++) echo "<option>$i</option>"; ?></select>
<button type="button" id="b"></button>
<script>
const t=document.getElementById('t'),d=document.getElementById('d'),I=document.getElementById('i'),n=document.getElementById('n'),b=document.getElementById('b');
let s=0,comb='',id=0,left=0;
function fit(){
  const w=document.documentElement.clientWidth-48,l=d.textContent.length||1;
  d.style.fontSize=Math.max(28,Math.min(96,w/(l*.62)))+'px';
}
function stop(){clearInterval(id);id=0}
function gen(){
  const a=[...'123456789'];
  for(let i=8;i>0;i--){const j=Math.random()*(i+1)|0;[a[i],a[j]]=[a[j],a[i]]}
  comb=a.slice(0,+n.value).join(' ');
}
function phrase(n){
  const k=n%10,u=n%100,f=k==1&&u!=11?1:k>1&&k<5&&(u<12||u>14)?2:5;
  return s==1?'Тест начнётся через '+n+' '+(f==1?'секунду':f==2?'секунды':'секунд'):(f==1?'Осталась ':'Осталось ')+n+' '+(f==1?'секунда':f==2?'секунды':'секунд');
}
function count(n0,fn){
  left=n0;t.textContent=phrase(left);
  id=setInterval(()=>{if(--left<1){stop();fn()}else t.textContent=phrase(left)},1000);
}
function go(x){
  stop();s=x;
  if(!x){comb='';d.textContent='';d.style.visibility='visible'}
  if(x==2){d.textContent=comb;d.style.visibility='visible';fit()}
  if(x==3)d.style.visibility='hidden';
  if(x==4){d.style.visibility='visible';fit()}
  t.hidden=x<1||x>2;
  I.hidden=x!=0;
  n.hidden=x==1||x==2;
  b.hidden=x==1||x==2;
  b.textContent=['Начать тест','','','Сверить ответ','Начать новый тест'][x];
}
b.onclick=()=>{
  if(!s){gen();go(1);count(3,()=>{go(2);count(10,()=>go(3))})}
  else if(s==3)go(4);
  else if(s==4)go(0);
};
n.onchange=()=>{if(s==3||s==4)go(0)};
addEventListener('resize',()=>{if(d.textContent)fit()});
go(0);
</script>
</body></html>
