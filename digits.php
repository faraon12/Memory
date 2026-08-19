<!DOCTYPE html>
<html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover"><title>Digits</title>
<style>
html{-webkit-text-size-adjust:100%}
body{margin:0;min-height:100dvh;display:flex;flex-direction:column;align-items:center;justify-content:center;background:#fff;gap:24px;padding:env(safe-area-inset-top) 16px env(safe-area-inset-bottom)}
#d{font-family:ui-monospace,Menlo,Consolas,monospace;color:#000;line-height:1.2;white-space:nowrap}
#n{font-size:24px;min-height:44px}
#s{font-size:32px;min-height:44px}
</style></head>
<body>
<div id="d"></div>
<select id="n"><?php for($i=5;$i<=10;$i++) echo "<option>$i</option>"; ?></select>
<button id="s">Submit</button>
<script>
const d=document.getElementById('d'),n=document.getElementById('n');
function fit(){
  const w=document.documentElement.clientWidth-48,l=d.textContent.length||1;
  d.style.fontSize=Math.max(28,Math.min(96,w/(l*.62)))+'px';
}
function g(){
  const a=[...'0123456789'];
  for(let i=9;i>0;i--){const j=Math.random()*(i+1)|0;[a[i],a[j]]=[a[j],a[i]]}
  d.textContent=a.slice(0,+n.value).join(' ');
  fit();
}
n.onchange=g;
document.getElementById('s').onclick=e=>{e.preventDefault();g()};
addEventListener('resize',fit);
g();
</script>
</body></html>
