'use strict';
const $=s=>document.querySelector(s), root=$('#content'), all=data.products.filter(p=>p.is_active);
const get=id=>all.find(p=>p.id===Number(id)), money=v=>Number(v).toLocaleString('ru-RU')+' ₽';
const cat=p=>data.categories.find(c=>c.id===p.category_id).name;
let cart={},orders=[],user=false,timer,back='#catalog';
try{
 const state=JSON.parse(localStorage.getItem('popshop-demo-v1')||'{}');
 cart=state.cart||{};orders=state.orders||[];user=!!state.user;
}catch{}
function save(){try{localStorage.setItem('popshop-demo-v1',JSON.stringify({cart,orders,user}))}catch{}}
function toast(text){clearTimeout(timer);$('#notice').textContent=text;$('#notice').hidden=false;timer=setTimeout(()=>$('#notice').hidden=true,2400)}
const count=p=>Math.max(0,Math.min(p.stock,parseInt(cart[p.id])||0));
function nav(){
 $('#nav').innerHTML='<a class="brand" href="#catalog">Pop<i>Shop</i></a><a href="#catalog">Каталог</a><a href="#cart">Корзина <span class="badge text-bg-warning">'+all.reduce((a,p)=>a+count(p),0)+'</span></a>'+(user?'<a href="#orders">Мои заказы</a><button data-logout>Выйти</button>':'<a href="#login">Вход</a>');
}
function art(p){
 if(p.image)return '<div class="art"><img src="'+p.image+'" alt="'+p.name+'"></div>';
 const [bg,ink,sun]=({1:['#b8e3f5','#243460','#ff673d'],2:['#d4efd2','#114844','#ffba41'],3:['#ecdfff','#341954','#fc6a94'],4:['#ffdfaf','#202936','#f8492c'],5:['#b5caf1','#172849','#96eeec'],7:['#2a2356','#181531','#ff9e59'],8:['#6551aa','#161937','#ff8090'],9:['#f5dab0','#262531','#dc4531'],10:['#a4ced1','#13273b','#f96236']})[p.id];
 let scene='<circle cx="210" cy="94" r="67" fill="'+sun+'"/>';
 if(p.category_id===4||p.category_id===3){
 scene+='<path d="M0 166L54 113 76 129 154 47 208 126 237 110 275 143 320 92 400 166V222H0" fill="'+ink+'"/><path d="M124 79L154 47 181 86 158 71 151 82 145 71Z" fill="white"/>';
 if(p.id===8||p.id===10)scene+=Array.from({length:22},(_,i)=>'<path fill="'+ink+'" d="M'+i*19+' 220v-'+(70+(i*79)%109)+'h16V220Z"/><rect x="'+(i*19+3)+'" y="'+(160-(i*79)%109)+'" width="4" height="9" fill="'+sun+'"/>').join('');
 if(p.id===7)scene+='<ellipse cx="210" cy="94" rx="120" ry="15" transform="rotate(-18 210 94)" fill="none" stroke="#fff" stroke-width="5"/>';
 scene+='<text x="200" y="194" font-size="17" font-weight="800" text-anchor="middle" fill="white" letter-spacing="3">'+({7:'ОДИССЕЯ',8:'КИБЕРПАНК',9:'ПУТЬ ВОИНА',10:'ТЁМНЫЙ РАССВЕТ'})[p.id]+'</text>';
 }else if(p.category_id===2){
 scene+='<path fill="'+ink+'" d="M165 37L126 52 96 107 136 127 148 105V196H252V105L264 127 304 107 274 52 235 37Q200 74 165 37Z"/><path fill="'+sun+'" d="M188 88h24v10h10v22h-10v10h-24v-10h-10V98h10Z"/><path stroke="'+ink+'" stroke-width="6" d="M193 103v9m14-9v9"/>';
 if(p.id===5)scene+='<path fill="'+ink+'" d="M154 55Q164 -18 220 15L247 56Z"/><path fill="none" stroke="white" stroke-width="2" d="M172 44L199 61 227 44M186 145H216L233 168H167Z"/>';
 }else{
 scene+='<g fill="'+ink+'"><ellipse cx="200" cy="196" rx="84" ry="7" opacity=".2"/><path d="M170 127H230L252 167 237 172 224 155 232 194H207L200 169 193 194H168L176 155 163 172 148 167Z"/><rect x="141" y="35" rx="42" width="118" height="104"/>'+(p.id===1?'':'<path d="M152 87L115 17 179 56H221L285 17 248 87Z"/>')+'</g><rect x="156" y="70" rx="18" width="88" height="42" fill="'+bg+'"/><path stroke="'+ink+'" stroke-width="8" d="M181 83v14m38-14v14"/><circle fill="'+sun+'" cx="200" cy="150" r="8"/>';
 }
 return '<div class="art"><svg role="img" aria-label="Иллюстрация товара" viewBox="0 0 400 216" preserveAspectRatio="xMidYMid slice"><rect width="400" height="216" fill="'+bg+'"/>'+scene+'</svg></div>'
}
function buy(p){return '<div class="mt-auto price">'+money(p.price)+'</div><div class="stock mb-3">В наличии '+p.stock+' шт.</div><button class="btn btn-dark w-100" data-add="'+p.id+'">В корзину</button>'}
function cards(list){return '<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">'+list.map(p=>'<div class="col"><article class="card h-100 shadow-sm"><a href="#product/'+p.slug+'">'+art(p)+'</a><div class="card-body"><div class="tag">'+cat(p)+'</div><h2><a href="#product/'+p.slug+'">'+p.name+'</a></h2><p>'+p.description+'</p>'+buy(p)+'</div></article></div>').join('')+'</div>'}
function catalog(q){
 back=location.hash||'#catalog';
 const search=(q.get('search')||'').trim().toLowerCase(), category=q.get('category'), sort=q.get('sort');
 const list=all.filter(p=>(!category||p.category_id==category)&&(p.name+' '+p.description).toLowerCase().includes(search));
 list.sort(sort==='asc'?(a,b)=>a.price-b.price:sort==='desc'?(a,b)=>b.price-a.price:sort==='name'?(a,b)=>a.name.localeCompare(b.name,'ru'):(a,b)=>b.id-a.id);
 const pages=Math.ceil(list.length/9),page=Math.max(1,Math.min(pages,parseInt(q.get('page'))||1));
 root.innerHTML='<h1>Каталог товаров</h1><form id="filters" class="row g-2 mb-4"><div class="col-md-4"><input class="form-control" type="search" name="search" placeholder="Поиск по названию и описанию" aria-label="Поиск"></div><div class="col-6 col-md-3"><select class="form-select" name="category" aria-label="Категория"><option value="">Все категории</option>'+data.categories.map(c=>'<option value="'+c.id+'">'+c.name+'</option>').join('')+'</select></div><div class="col-6 col-md-3"><select class="form-select" name="sort" aria-label="Сортировка"><option value="new">Сначала новые</option><option value="asc">Сначала дешёвые</option><option value="desc">Сначала дорогие</option><option value="name">По названию</option></select></div><div class="d-flex gap-2 col-md-2"><button class="btn btn-dark flex-grow-1">Найти</button><a class="btn btn-outline-secondary" href="#catalog">Сброс</a></div></form>'+(list.length?cards(list.slice((page-1)*9,page*9)):'<p>Ничего не найдено. Измените запрос или сбросьте фильтры.</p>')+'<div class="mt-4 d-flex gap-2 justify-content-center" id="pages"></div>';
 const form=$('#filters');for(const el of form.elements)if(el.name&&q.has(el.name))el.value=q.get(el.name);
 form.onsubmit=e=>{e.preventDefault();location.hash='catalog?'+new URLSearchParams(new FormData(form))};
 if(pages>1)for(let i=1;i<=pages;i++){q.set('page',i);let a=document.createElement('a');a.href='#catalog?'+q;a.textContent=i;a.className='btn '+(page===i?'btn-dark':'btn-outline-secondary');$('#pages').append(a)}
}

const home='<a class="btn btn-outline-dark" href="#catalog">Вернуться в каталог</a>';
const selected=()=>all.filter(p=>count(p));
function summary(items,editable=false){
 let total=0;
 const lines=items.map(([id,n])=>{
 const p=get(id);if(!p||!Number.isInteger(n))return '';
 total+=n*p.price;
 return '<div class="d-flex flex-wrap gap-3 align-items-center border-bottom py-3"><a class="me-auto fw-semibold" href="#product/'+p.slug+'">'+p.name+'</a><div class="d-flex gap-2 align-items-center">'+(editable?'<button class="btn btn-light" data-minus="'+p.id+'" aria-label="Уменьшить">−</button>'+n+'<button class="btn btn-light" data-add="'+p.id+'" aria-label="Увеличить">+</button>':n+' шт.')+'</div><strong>'+money(p.price*n)+'</strong>'+(editable?'<button class="btn btn-sm btn-outline-danger" data-remove="'+p.id+'">Удалить</button>':'')+'</div>'
 }).join('');
 return '<section class="card p-4 mb-3">'+lines+'<div class="price mt-3">Итого '+money(total)+'</div></section>';
}
function render(){
 nav();const [route,query]=location.hash.slice(1).split('?'), items=selected().map(p=>[p.id,count(p)]);let p;
 if(route==='checkout'&&!user){ location.replace('#login?next=checkout');return }
 if(route.startsWith('product/')&&(p=all.find(p=>p.slug===route.slice(8)))){
 const related=all.filter(x=>x.category_id===p.category_id&&x!==p).slice(0,3);
 root.innerHTML='<a class="btn btn-outline-secondary mb-4" id="back">← Назад в каталог</a><section class="row g-4 detail align-items-center mb-5"><div class="col-md-5">'+art(p)+'</div><div class="col-md-7"><p>'+cat(p)+'</p><h1>'+p.name+'</h1><p>'+p.description+'</p>'+buy(p)+'</div></section>'+(related.length?'<h2 class="mb-3">Другие товары категории</h2>'+cards(related):'');
 $('#back').href=back;
 }else if(route==='cart'||route==='checkout'){
 const checkout=route==='checkout';
 root.innerHTML='<h1>'+(checkout?'Оформление заказа':'Корзина')+'</h1>'+(!items.length?'<p>В корзине пока нет товаров.</p>'+home:summary(items,!checkout)+(checkout?'<p>Это демонстрация. Заказ сохранится только в этом браузере. Доставка и оплата не выполняются.</p><a class="btn btn-outline-secondary me-2" href="#cart">Назад</a><button class="btn btn-dark" data-order>Подтвердить демозаказ</button>':'<div class="d-flex gap-2 flex-wrap">'+home+'<a class="btn btn-dark" href="#'+(user?'checkout':'login?next=checkout')+'">Оформить заказ</a></div>'));
 }else if(route==='login'||route==='orders'&&!user){
 root.innerHTML='<h1>Вход в демоверсию</h1><p>Попробуйте магазин как покупатель. Регистрация и пароль не нужны. Корзина и заказы сохраняются только в вашем браузере.</p><button class="btn btn-dark" data-login>Войти как покупатель</button>';
 }else if(route==='orders'){
 root.innerHTML='<h1>Мои заказы</h1>'+(orders.length?orders.map((order,i)=>'<h2>Демозаказ № '+(orders.length-i)+' · '+new Date(order.date).toLocaleDateString('ru-RU')+'</h2>'+summary(order.items)).join(''):'<p>Здесь появятся ваши демозаказы.</p>')+home;
 }else catalog(new URLSearchParams(query));
 document.title=($('#content h1')?.textContent||'Каталог')+' · PopShop';
}
document.addEventListener('click',e=>{
 const button=e.target.closest('button');if(!button)return;
 const d=button.dataset,p=get(d.add||d.minus||d.remove);
 if(p){
 if(d.add&&count(p)>=p.stock){toast('В корзине весь доступный остаток');return}
 cart[p.id]=d.remove?0:Math.max(0,count(p)+(d.add?1:-1));save();nav();
 if(location.hash==='#cart')render();else toast('Добавлено в корзину · '+count(p)+' шт.');
 }else if('login'in d){user=true;save();location.hash=location.hash.includes('next=checkout')?'checkout':'orders'}
 else if('logout'in d){user=false;save();location.hash='catalog';render()}
 else if('order'in d&&user&&selected().length){orders.unshift({date:Date.now(),items:selected().map(p=>[p.id,count(p)])});cart={};save();location.hash='orders';toast('Демозаказ сохранён')}
});
window.addEventListener('hashchange',()=>{render();window.scrollTo(0,0)});
render();
