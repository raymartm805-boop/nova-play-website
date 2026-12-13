'use strict';
(() => {
 const modal=document.querySelector('#info-modal');
 const title=document.querySelector('#info-title');
 const copy=document.querySelector('#info-copy');
 function openInfo(message){if(!modal)return;title.textContent='Nova Play information';copy.textContent=message||'This section is a preview only.';modal.hidden=false;}
 function closeInfo(){if(modal)modal.hidden=true;}
 document.querySelectorAll('[data-info]').forEach(el=>el.addEventListener('click',()=>openInfo(el.dataset.info)));
 modal?.querySelector('.close-info')?.addEventListener('click',closeInfo);
 modal?.addEventListener('click',e=>{if(e.target===modal)closeInfo();});
 document.addEventListener('keydown',e=>{if(e.key==='Escape')closeInfo();});
 document.querySelectorAll('.payment-methods button').forEach(button=>button.addEventListener('click',()=>{
   document.querySelectorAll('.payment-methods button').forEach(x=>x.classList.remove('selected'));
   button.classList.add('selected');
 }));
 document.querySelectorAll('[data-amount]').forEach(button=>button.addEventListener('click',()=>{
   document.querySelectorAll('[data-amount]').forEach(x=>x.classList.remove('selected'));
   button.classList.add('selected');
   const input=document.querySelector('#custom-amount');if(input)input.value=button.dataset.amount;
 }));
 const input=document.querySelector('#custom-amount');
 input?.addEventListener('input',()=>document.querySelectorAll('[data-amount]').forEach(x=>x.classList.toggle('selected',x.dataset.amount===input.value)));
 const search=document.querySelector('#game-search');
 const cards=[...document.querySelectorAll('[data-game-title]')];
 let selected='All';
 function filter(){const q=(search?.value||'').toLowerCase().trim();let count=0;cards.forEach(card=>{const show=card.dataset.gameTitle.includes(q)&&(selected==='All'||card.dataset.gameCategory===selected);card.hidden=!show;if(show)count++;});const empty=document.querySelector('#no-games');if(empty)empty.hidden=count!==0;}
 search?.addEventListener('input',filter);
 document.querySelectorAll('[data-filter]').forEach(button=>button.addEventListener('click',()=>{selected=button.dataset.filter;document.querySelectorAll('[data-filter]').forEach(x=>x.classList.toggle('active',x===button));filter();}));
})();
