<!DOCTYPE html>
<html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover"><title>Find7</title>
<style>
html{-webkit-text-size-adjust:100%}
body{margin:0;min-height:100dvh;display:flex;flex-direction:column;align-items:center;justify-content:safe center;background:#fff;gap:24px;box-sizing:border-box;padding:env(safe-area-inset-top) max(16px,env(safe-area-inset-right)) env(safe-area-inset-bottom) max(16px,env(safe-area-inset-left))}
#d{font-family:ui-monospace,Menlo,Consolas,monospace;color:#000;line-height:1.2}
#d div{white-space:nowrap}
#d span{font-size:50%;display:inline-block;min-width:3ch;text-align:right}
#b{display:flex;flex-wrap:wrap;justify-content:center;gap:16px}
#b button{font-size:32px;min-height:44px}
@page{size:A4 portrait;margin:12mm}
@media print{
html,body{min-height:0;height:auto;margin:0;padding:0;background:#fff}
#b{display:none}
#d{font-size:10mm!important;line-height:1.2;page-break-inside:avoid;break-inside:avoid;color:#000;-webkit-print-color-adjust:exact;print-color-adjust:exact}
}
</style></head>
<body>
<div id="d"></div>
<div id="b"><button type="button" id="s">Submit</button><button type="button" id="p">Печать</button></div>
<script>
const d=document.getElementById('d'),N7='012345689';
function fit(){
  d.style.fontSize=Math.max(28,Math.min(96,(document.documentElement.clientWidth-48)/(21.5*.62)))+'px';
}
function g(){
  const a=[],ix=[];
  for(let i=0;i<200;i++){a[i]=N7[Math.random()*9|0];ix[i]=i}
  for(let i=199;i>0;i--){const j=Math.random()*(i+1)|0;[ix[i],ix[j]]=[ix[j],ix[i]]}
  for(let i=0;i<40;i++)a[ix[i]]='7';
  let h='';
  for(let r=0;r<20;r++)h+='<div><span>'+(r+1)+')</span> '+a.slice(r*10,r*10+10).join(' ')+'</div>';
  d.innerHTML=h;
  fit();
}
document.getElementById('s').onclick=e=>{e.preventDefault();g()};
document.getElementById('p').onclick=()=>print();
addEventListener('resize',fit);
addEventListener('orientationchange',fit);
g();
</script>
</body></html>
