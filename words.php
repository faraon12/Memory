<?php header('Cache-Control: no-store'); ?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover"><title>Words</title>
<style>
html{-webkit-text-size-adjust:100%}
body{margin:0;min-height:100dvh;display:flex;flex-direction:column;align-items:center;justify-content:center;background:#fff;gap:24px;padding:env(safe-area-inset-top) 16px env(safe-area-inset-bottom)}
#t,#i{font:16px/1.45 sans-serif;color:#000;max-width:360px}
#t{text-align:center}
#i{text-align:left}
#d{font:22px/1.35 sans-serif;color:#000;text-align:center;padding:0 20px;max-width:393px;user-select:none}
button{font-size:32px;min-height:44px}
</style></head>
<body>
<div id="t"></div>
<div id="d"></div>
<div id="i">Тест: Отложенная память<br><br>Как проводить<br>1. Берём последовательность из 10 слов: например  стол — яблоко — река — машина — книга — лампа — собака — море — ключ — дерево<br>2. Запоминаем её за 30 секунд.<br>3. Последовательность пропадает.<br>4. Надо воспроизвести слова в том же порядке.<br>5. Записываете результат: например, 7/10.<br>6. Через 5 минут: Напишите все слова, которые были в списке. Получаем: Отсроченное воспроизведение: 5/10.<br>7. Именно этот показатель отслеживать особенно внимательно.<br>8. Затем переходите к следующей последовательности.</div>
<button type="button" id="b"></button>
<script>
const W='яблоко, река, облако, машина, дерево, солнце, книга, окно, дорога, ветер, море, город, птица, камень, трава, молоко, сахар, письмо, стол, кресло, музыка, радуга, здание, цветок, поезд, лес, озеро, берег, песок, звезда, луна, огонь, вода, хлеб, сыр, чашка, ложка, тарелка, телефон, компьютер, экран, лампа, комната, потолок, зеркало, кровать, подушка, одеяло, рубашка, куртка, обувь, шапка, сумка, кошелек, ключ, замок, дверь, лестница, балкон, сад, улица, площадь, магазин, рынок, школа, учитель, ученик, доктор, водитель, художник, песня, танец, театр, фильм, картина, журнал, газета, история, память, вопрос, ответ, начало, конец, причина, случай, пример, задача, решение, мысль, слово, голос, разговор, встреча, праздник, работа, отдых, утро, вечер, неделя, месяц, время, часы, минутка, секунда, сегодня, завтра, вчера, быстро, медленно, далеко, близко, вместе, отдельно, радость, надежда, мечта, улыбка, сердце, семья, дружба'.split(', ');
const t=document.getElementById('t'),d=document.getElementById('d'),I=document.getElementById('i'),b=document.getElementById('b');
let s=0,comb='',id=0,left=0;
function stop(){clearInterval(id);id=0}
function gen(){
  const a=W.slice();
  for(let i=a.length-1;i>0;i--){const j=Math.random()*(i+1)|0;[a[i],a[j]]=[a[j],a[i]]}
  comb=a.slice(0,10).join(', ');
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
  if(x==2){d.textContent=comb;d.style.visibility='visible'}
  if(x==3)d.style.visibility='hidden';
  if(x==4)d.style.visibility='visible';
  t.hidden=x<1||x>2;
  I.hidden=x!=0;
  b.hidden=x==1||x==2;
  b.textContent=['Начать тест','','','Сверить ответ','Начать новый тест'][x];
}
b.onclick=()=>{
  if(!s){gen();go(1);count(3,()=>{go(2);count(30,()=>go(3))})}
  else if(s==3)go(4);
  else if(s==4)go(0);
};
go(0);
</script>
</body></html>
