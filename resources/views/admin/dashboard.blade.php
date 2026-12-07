@extends('layouts.admin')
@section('title', 'Dashboard')
@push('scripts')
<script>
const D = @json($dashboard);
const ANALYTICS_URL = @json(route('admin.analytics.data'));
const CATALOGUE = {
  data: @json(route('admin.catalogue.data')),
  store: @json(route('admin.catalogue.store')),
  item: @json(route('admin.catalogue.update', ['book' => '__ID__']))
};
const URLS = D.urls || {};
const DAY = D.daily || {};
const revA = DAY.revenue || [], ordA = DAY.orders || [], pendA = DAY.pending || [], delivA = DAY.delivered || [], newcA = DAY.newCustomers || [];

const T = {en:{dashboard:"Dashboard",catalogue:"Catalogue",orders:"Orders",inventory:"Inventory",warehouse:"Warehouse",procurement:"Procurement",fulfillment:"Fulfillment",delivery:"Delivery",customers:"Customers",promotions:"Promotions",reviews:"Reviews",finance:"Finance",analytics:"Analytics",access:"Users and access",settings:"Settings",search:"Search orders, ISBN, customers…",welcome:"Welcome back",welcomeSub:"Here is how Nakala Supply is doing.",note:"Live figures from your database.",d7:"7 days",d30:"30 days",d90:"90 days",refresh:"Refresh",rev:"Revenue",ord:"Orders",pend:"Pending orders",deliv:"Delivered",low:"Low-stock titles",newc:"New customers",vs:"vs previous period",trend:"Sales trend",line:"Line",bar:"Bar",byStatus:"Orders by status",top:"Top-selling publications",alerts:"Inventory alerts",recent:"Recent orders",dov:"Delivery overview",appr:"Pending approvals",qa:"Quick actions",qNew:"New order",qBook:"Add book",qRecv:"Receive stock",qCour:"Assign courier",succ:"Delivery success rate",failed:"Failed",units:"units left",order:"Order",customer:"Customer",items:"Items",total:"Total",status:"Status",date:"Date",titleC:"Title",skuC:"SKU",priceC:"Price",stockC:"Stock",statusC:"Status",onHand:"On hand",reserved:"Reserved",loc:"Location",reorder:"Reorder at",courier:"Courier",zone:"Zone",orders_n:"Orders",spent:"Spent",region:"Region",s_aw:"Awaiting payment",s_pr:"Processing",s_pk:"Packed",s_tr:"In transit",s_dl:"Delivered",s_cx:"Cancelled",s_fl:"Failed",emptyT:"This module is ready for your data",emptyS:"Nothing to show yet. Records will appear here once the backend is connected.",none:"No matching records",refreshed:"Data refreshed",langSet:"Language: English",themeSet:"Theme changed",soon:"Opening form…",chartAlt:"Sales per day, TZS",owner:"Business owner",noPrev:"no data"},
sw:{dashboard:"Dashibodi",catalogue:"Katalogi",orders:"Oda",inventory:"Hesabu ya stoo",warehouse:"Ghala",procurement:"Manunuzi",fulfillment:"Utekelezaji wa oda",delivery:"Usafirishaji",customers:"Wateja",promotions:"Punguzo",reviews:"Maoni",finance:"Fedha",analytics:"Takwimu",access:"Watumiaji na ruhusa",settings:"Mipangilio",search:"Tafuta oda, ISBN, wateja…",welcome:"Karibu tena",welcomeSub:"Hali ya Nakala Supply kwa sasa.",note:"Takwimu halisi kutoka hifadhidata yako.",d7:"Siku 7",d30:"Siku 30",d90:"Siku 90",refresh:"Onyesha upya",rev:"Mapato",ord:"Oda",pend:"Oda zinazosubiri",deliv:"Zilizowasilishwa",low:"Vitabu vinavyoisha",newc:"Wateja wapya",vs:"ikilinganishwa na kipindi kilichopita",trend:"Mwenendo wa mauzo",line:"Mstari",bar:"Nguzo",byStatus:"Oda kwa hali",top:"Machapisho yanayouzwa zaidi",alerts:"Tahadhari za stoo",recent:"Oda za hivi karibuni",dov:"Muhtasari wa usafirishaji",appr:"Idhini zinazosubiri",qa:"Vitendo vya haraka",qNew:"Oda mpya",qBook:"Ongeza kitabu",qRecv:"Pokea bidhaa",qCour:"Mpe msafirishaji",succ:"Kiwango cha mafanikio ya usafirishaji",failed:"Zilizoshindwa",units:"vimebaki",order:"Oda",customer:"Mteja",items:"Vitu",total:"Jumla",status:"Hali",date:"Tarehe",titleC:"Kichwa",skuC:"SKU",priceC:"Bei",stockC:"Stoo",statusC:"Hali",onHand:"Vilivyopo",reserved:"Vilivyohifadhiwa",loc:"Eneo",reorder:"Agiza ikifika",courier:"Msafirishaji",zone:"Kanda",orders_n:"Oda",spent:"Matumizi",region:"Mkoa",s_aw:"Inasubiri malipo",s_pr:"Inaandaliwa",s_pk:"Imefungwa",s_tr:"Njiani",s_dl:"Imewasilishwa",s_cx:"Imeghairiwa",s_fl:"Imeshindikana",emptyT:"Sehemu hii iko tayari kwa data yako",emptyS:"Hakuna cha kuonyesha bado. Rekodi zitaonekana hapa baada ya kuunganisha mfumo wa nyuma.",none:"Hakuna rekodi zinazolingana",refreshed:"Data imesasishwa",langSet:"Lugha: Kiswahili",themeSet:"Mandhari imebadilishwa",soon:"Inafungua fomu…",chartAlt:"Mauzo kwa siku, TZS",owner:"Mmiliki wa biashara",noPrev:"hakuna data"}};

Object.assign(T.en,{anSub:"Live performance, trends and activity from your database.",anPeriod:"Period",anFrom:"From",anTo:"To",anStatus:"Status",anCategory:"Category",anAll:"All",anCompare:"Compare",anOn:"On",anOff:"Off",anReset:"Reset",anExport:"Export CSV",anRevenue:"Revenue",anOrdersK:"Orders",anCompleted:"Completed orders",anPendingK:"Pending orders",anAov:"Average order value",anNewCust:"New customers",anVs:"previous",anTrendTitle:"Performance trend",anPrevOrders:"Previous period",anArea:"Area",anLine:"Line",anBar:"Bar",anDist:"Distribution",anByStatus:"Orders by status",anByPayment:"Payment status",anByCategory:"Revenue by category",anComp:"Comparative analysis",anMoM:"This month vs last month",anYoY:"This year vs last year",anCatCompare:"Revenue by category (last 30 days vs previous)",anRegions:"Orders by region",anCurrent:"Current",anPrevious:"Previous",anActivity:"Activity insights",anHeat:"Order activity by day and hour",anPeakHour:"Peak hour",anPeakDay:"Peak day",anBusiest:"Busiest day",anLast7:"Last 7 days",anDrivers:"Delivery performance",anAssigned:"Assigned",anDeliveredLbl:"Delivered",anFunnel:"Order funnel",fPlaced:"Placed",fPaid:"Paid",fDispatched:"Dispatched",fDelivered:"Delivered",anTable:"Detailed analytics",anTableHint:"Per publication for the selected period",anSearch:"Search publications…",anRows:"rows",anShowing:"Showing",anOf:"of",colTitle:"Publication",colCategory:"Category",colOrders:"Orders",colUnits:"Units",colRevenue:"Revenue",colCompleted:"Completed",colPending:"Pending",colFailed:"Failed",colShare:"Share",colGrowth:"Growth",anError:"Could not load analytics.",anErrorSub:"Something went wrong. Please try again.",anRetry:"Retry",anNoData:"No data for this selection",anExported:"Export ready",anTotal:"Total",pPaid:"Paid",pPending:"Pending",pFailed:"Failed",pRefunded:"Refunded",anDrillHint:"Tip: click a segment or bar to filter the dashboard.",r_today:"Today",r_yesterday:"Yesterday",r_7d:"Last 7 days",r_30d:"Last 30 days",r_90d:"Last 90 days",r_this_month:"This month",r_last_month:"Last month",r_this_year:"This year",r_custom:"Custom range"});
Object.assign(T.sw,{anSub:"Utendaji, mienendo na shughuli halisi kutoka hifadhidata yako.",anPeriod:"Kipindi",anFrom:"Kutoka",anTo:"Hadi",anStatus:"Hali",anCategory:"Kategoria",anAll:"Zote",anCompare:"Linganisha",anOn:"Ndiyo",anOff:"Hapana",anReset:"Weka upya",anExport:"Hamisha CSV",anRevenue:"Mapato",anOrdersK:"Oda",anCompleted:"Oda zilizokamilika",anPendingK:"Oda zinazosubiri",anAov:"Thamani ya wastani ya oda",anNewCust:"Wateja wapya",anVs:"iliyopita",anTrendTitle:"Mwenendo wa utendaji",anPrevOrders:"Kipindi kilichopita",anArea:"Eneo",anLine:"Mstari",anBar:"Nguzo",anDist:"Mgawanyo",anByStatus:"Oda kwa hali",anByPayment:"Hali ya malipo",anByCategory:"Mapato kwa kategoria",anComp:"Uchanganuzi linganishi",anMoM:"Mwezi huu dhidi ya uliopita",anYoY:"Mwaka huu dhidi ya uliopita",anCatCompare:"Mapato kwa kategoria (siku 30 dhidi ya zilizopita)",anRegions:"Oda kwa mkoa",anCurrent:"Sasa",anPrevious:"Iliyopita",anActivity:"Maarifa ya shughuli",anHeat:"Shughuli za oda kwa siku na saa",anPeakHour:"Saa ya kilele",anPeakDay:"Siku ya kilele",anBusiest:"Siku yenye shughuli nyingi",anLast7:"Siku 7 zilizopita",anDrivers:"Utendaji wa usafirishaji",anAssigned:"Zilizopewa",anDeliveredLbl:"Zilizowasilishwa",anFunnel:"Mkondo wa oda",fPlaced:"Zilizowekwa",fPaid:"Zilizolipwa",fDispatched:"Zilizotumwa",fDelivered:"Zilizowasilishwa",anTable:"Takwimu za kina",anTableHint:"Kwa kila chapisho katika kipindi kilichochaguliwa",anSearch:"Tafuta machapisho…",anRows:"safu",anShowing:"Inaonyesha",anOf:"kati ya",colTitle:"Chapisho",colCategory:"Kategoria",colOrders:"Oda",colUnits:"Vitengo",colRevenue:"Mapato",colCompleted:"Zilizokamilika",colPending:"Zinasubiri",colFailed:"Zilizoshindwa",colShare:"Sehemu",colGrowth:"Ukuaji",anError:"Imeshindwa kupakia takwimu.",anErrorSub:"Kuna hitilafu. Tafadhali jaribu tena.",anRetry:"Jaribu tena",anNoData:"Hakuna data kwa chaguo hili",anExported:"Hamisho liko tayari",anTotal:"Jumla",pPaid:"Zilizolipwa",pPending:"Zinasubiri",pFailed:"Zilizoshindwa",pRefunded:"Zilizorejeshwa",anDrillHint:"Kidokezo: gusa sehemu au nguzo ili kuchuja dashibodi.",r_today:"Leo",r_yesterday:"Jana",r_7d:"Siku 7 zilizopita",r_30d:"Siku 30 zilizopita",r_90d:"Siku 90 zilizopita",r_this_month:"Mwezi huu",r_last_month:"Mwezi uliopita",r_this_year:"Mwaka huu",r_custom:"Kipindi maalum"});
Object.assign(T.en,{grpOverview:"Overview",grpSales:"Sales & customers",grpCatalogue:"Catalogue & stock",grpOperations:"Operations",grpFinance:"Finance",grpSystem:"Administration",notifTitle:"Notifications",notifClear:"Clear",notifEmpty:"You're all caught up.",notifCleared:"Notifications cleared",notifApproval:"Payment to confirm",notifLow:"{n} low-stock titles",notifLowSub:"Reorder soon to avoid stock-outs",notifOrder:"New order",accDashboard:"Dashboard",accSettings:"Settings",accAccess:"Users & access",accLogout:"Log out",mClose:"Close",mCancel:"Cancel",mNewOrder:"New order",mAddBook:"Add publication",mReceiveStock:"Receive stock",mAssignCourier:"Assign courier",mCustomer:"Customer name",mEmail:"Email",mPhone:"Phone",mBook:"Publication",mBookPh:"Title or ISBN",mQty:"Quantity",mNotes:"Notes",mNotesPh:"Delivery instructions, coupon…",mDemoNote:"Demo form — no records are created.",mCreateOrder:"Create order",mTitle:"Title",mSku:"SKU",mPrice:"Price (TZS)",mStock:"Opening stock",mStatus:"Status",mPublished:"Published",mDraft:"Draft",mSaveBook:"Save publication",mBookOrSku:"Publication or SKU",mBookOrSkuPh:"Title or SKU",mQtyReceived:"Quantity received",mWarehouse:"Warehouse",mReceive:"Receive stock",mOrderNo:"Order number",mCourier:"Courier",mCourierPh:"Driver or fleet",mZone:"Zone / city",mAssign:"Assign courier",mSubmitted:"Form submitted"});
Object.assign(T.sw,{grpOverview:"Muhtasari",grpSales:"Mauzo na wateja",grpCatalogue:"Katalogi na stoo",grpOperations:"Utekelezaji",grpFinance:"Fedha",grpSystem:"Utawala",notifTitle:"Taarifa",notifClear:"Futa",notifEmpty:"Hakuna taarifa mpya.",notifCleared:"Taarifa zimefutwa",notifApproval:"Malipo ya kuthibitisha",notifLow:"Vitabu {n} vinavyoisha",notifLowSub:"Agiza upya kabla ya kuisha",notifOrder:"Oda mpya",accDashboard:"Dashibodi",accSettings:"Mipangilio",accAccess:"Watumiaji na ruhusa",accLogout:"Toka",mClose:"Funga",mCancel:"Ghairi",mNewOrder:"Oda mpya",mAddBook:"Ongeza chapisho",mReceiveStock:"Pokea stoo",mAssignCourier:"Mpe msafirishaji",mCustomer:"Jina la mteja",mEmail:"Barua pepe",mPhone:"Simu",mBook:"Chapisho",mBookPh:"Kichwa au ISBN",mQty:"Idadi",mNotes:"Maelezo",mNotesPh:"Maelekezo ya usafirishaji, kuponi…",mDemoNote:"Fomu ya majaribio — hakuna rekodi zinaundwa.",mCreateOrder:"Unda oda",mTitle:"Kichwa",mSku:"SKU",mPrice:"Bei (TZS)",mStock:"Stoo ya kuanzia",mStatus:"Hali",mPublished:"Imechapishwa",mDraft:"Rasimu",mSaveBook:"Hifadhi chapisho",mBookOrSku:"Chapisho au SKU",mBookOrSkuPh:"Kichwa au SKU",mQtyReceived:"Idadi iliyopokelewa",mWarehouse:"Ghala",mReceive:"Pokea stoo",mOrderNo:"Namba ya oda",mCourier:"Msafirishaji",mCourierPh:"Dereva au kampuni",mZone:"Kanda / jiji",mAssign:"Mpe msafirishaji",mSubmitted:"Fomu imetumwa"});
Object.assign(T.en,{catSub:"Manage publications, pricing and stock.",catNew:"Add publication",catEdit:"Edit",catDelete:"Delete",catConfirmTitle:"Confirm deletion",catConfirmMsg:'Delete "{title}"? An administrator can restore it later.',catCreated:"Publication created",catUpdated:"Publication updated",catDeleted:"Publication deleted",catExported:"Export ready",catInvalid:"Please check the highlighted fields.",catForbidden:"You do not have permission to do that.",catError:"Something went wrong. Please try again.",catNone:"— None —",catSearchPh:"Search title, SKU or ISBN…",catStock:"Stock",catStockIn:"In stock",catStockLow:"Low stock",catStockOut:"Out of stock",catRowsLbl:"Rows",catColTitle:"Publication",catColSku:"SKU",catColAuthor:"Author",catColCategory:"Category",catColPrice:"Price",catColStock:"Stock",catColStatus:"Status",catColUpdated:"Updated",catColActions:"Actions",catAvailability:"Availability",catTotal:"Publications",catPublished:"Published",catLow:"Low stock",catOut:"Out of stock",catUnits:"Units on hand",mEditBook:"Edit publication",mSubtitle:"Subtitle",mIsbn:"ISBN",mAuthor:"Author",mCategory:"Category",mPublisher:"Publisher",mSalePrice:"Sale price (TZS)",mCostPrice:"Cost price (TZS)",mAvailability:"Availability",mLanguage:"Language",mDescription:"Description",mFlags:"Flags",mFeatured:"Featured",mBestseller:"Bestseller",mNewArrival:"New arrival",mDelete:"Delete",mConfirmTitle:"Confirm deletion",stDraft:"Draft",stReview:"In review",stApproved:"Approved",stPublished:"Published",stScheduled:"Scheduled",stUnpublished:"Unpublished",stArchived:"Archived",avInStock:"In stock",avLowStock:"Low stock",avOutOfStock:"Out of stock",avPreOrder:"Pre-order",avComingSoon:"Coming soon",avDiscontinued:"Discontinued"});
Object.assign(T.sw,{catSub:"Simamia machapisho, bei na stoo.",catNew:"Ongeza chapisho",catEdit:"Hariri",catDelete:"Futa",catConfirmTitle:"Thibitisha ufutaji",catConfirmMsg:'Futa "{title}"? Msimamizi anaweza kuirejesha baadaye.',catCreated:"Chapisho limeundwa",catUpdated:"Chapisho limesasishwa",catDeleted:"Chapisho limefutwa",catExported:"Hamisho liko tayari",catInvalid:"Tafadhali angalia sehemu zilizoonyeshwa.",catForbidden:"Hauna ruhusa ya kufanya hivi.",catError:"Kuna hitilafu. Tafadhali jaribu tena.",catNone:"— Hakuna —",catSearchPh:"Tafuta kichwa, SKU au ISBN…",catStock:"Stoo",catStockIn:"Ipo stoo",catStockLow:"Stoo ndogo",catStockOut:"Hakuna stoo",catRowsLbl:"Safu",catColTitle:"Chapisho",catColSku:"SKU",catColAuthor:"Mwandishi",catColCategory:"Kategoria",catColPrice:"Bei",catColStock:"Stoo",catColStatus:"Hali",catColUpdated:"Imesasishwa",catColActions:"Vitendo",catAvailability:"Upatikanaji",catTotal:"Machapisho",catPublished:"Imechapishwa",catLow:"Stoo ndogo",catOut:"Hakuna stoo",catUnits:"Vitengo vilivyopo",mEditBook:"Hariri chapisho",mSubtitle:"Kichwa kidogo",mIsbn:"ISBN",mAuthor:"Mwandishi",mCategory:"Kategoria",mPublisher:"Mchapishaji",mSalePrice:"Bei ya punguzo (TZS)",mCostPrice:"Bei ya gharama (TZS)",mAvailability:"Upatikanaji",mLanguage:"Lugha",mDescription:"Maelezo",mFlags:"Alama",mFeatured:"Iliyoangaziwa",mBestseller:"Inayouzwa zaidi",mNewArrival:"Mpya",mDelete:"Futa",mConfirmTitle:"Thibitisha ufutaji",stDraft:"Rasimu",stReview:"Inakaguliwa",stApproved:"Imeidhinishwa",stPublished:"Imechapishwa",stScheduled:"Imepangwa",stUnpublished:"Haijachapishwa",stArchived:"Imehifadhiwa",avInStock:"Ipo stoo",avLowStock:"Stoo ndogo",avOutOfStock:"Hakuna stoo",avPreOrder:"Agiza kwanza",avComingSoon:"Inakuja",avDiscontinued:"Imesitishwa",mCoverImages:"Picha za jalada",mFrontImage:"Jalada la mbele",mBackImage:"Jalada la nyuma",mImport:"Ingiza",mNoFile:"Hakuna faili",mImageHint:"Bandika kiungo cha picha au ingiza faili (kiwango cha juu 5MB)."});
const ICON={dashboard:"M3 11l9-8 9 8v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z",catalogue:"M4 19V5a2 2 0 0 1 2-2h13v16H6a2 2 0 0 0-2 2zM8 7h7",orders:"M6 6h15l-2 9H8zM6 6L5 3H2M9 20h.01M18 20h.01",inventory:"M21 8l-9-5-9 5v8l9 5 9-5zM3 8l9 5 9-5M12 13v8",warehouse:"M3 21V9l9-6 9 6v12M8 21v-7h8v7",procurement:"M9 3h6v3H9zM6 5H5v16h14V5h-1M9 12h6M9 16h4",fulfillment:"M3 7l9-4 9 4-9 4zM3 12l9 4 9-4M3 17l9 4 9-4",delivery:"M2 6h12v10H2zM14 9h4l3 3v4h-7M6 19.5h.01M17 19.5h.01",customers:"M16 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2M9.5 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8M21 21v-2a4 4 0 0 0-3-3.9",promotions:"M3 12V3h9l9 9-9 9zM7.5 7.5h.01",reviews:"M12 2l3 7 7 .6-5.3 4.7L18.2 22 12 18.3 5.8 22l1.5-7.7L2 9.6 9 9z",finance:"M3 7h16a2 2 0 0 1 2 2v10H5a2 2 0 0 1-2-2zM3 7l2-3h12M16 14h2",access:"M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z",settings:"M4 6h10M18 6h2M4 12h4M12 12h8M4 18h12M14 4v4M8 10v4M16 16v4"};
const ico=p=>`<svg class="i" viewBox="0 0 24 24"><path d="${p}"/></svg>`;
const NAV_GROUPS=[["grpSales",["orders","customers","promotions","reviews"]],["grpCatalogue",["catalogue","inventory","warehouse","procurement"]],["grpOperations",["fulfillment","delivery"]],["grpFinance",["finance"]],["grpSystem",["access","settings"]]];
const navLink=k=>`<a href="${URLS[k]||'#'}" data-go="${k}" ${k===S.view?'aria-current="page"':""}>${ico(ICON[k])}<span class="lbl">${t(k)}</span></a>`;
const ST={aw:["s_aw","var(--warn)"],pr:["s_pr","var(--info)"],pk:["s_pk","var(--brand-text)"],tr:["s_tr","var(--info)"],dl:["s_dl","var(--ok)"],cx:["s_cx","var(--bad)"],fl:["s_fl","var(--bad)"]};
const DCOLS={dl:"--ok",tr:"--info",pr:"--brand",pk:"--accent",aw:"--warn",cx:"--bad",fl:"--bad"};
const S={view:D.module||"dashboard",range:D.range||30,chart:"line",lang:"en",theme:"light",q:""};
const navClosed=new Set();
const $=s=>document.querySelector(s),$$=s=>[...document.querySelectorAll(s)];
const t=k=>T[S.lang][k]||k;
const nf=n=>new Intl.NumberFormat(S.lang==="sw"?"sw-TZ":"en-TZ").format(Math.round(n)||0);
const tzs=n=>"TZS "+(n>=1e6?(n/1e6).toFixed(1)+"M":nf(n));
const dfmt=d=>new Intl.DateTimeFormat(S.lang==="sw"?"sw-TZ":"en-GB",{day:"numeric",month:"short"}).format(new Date(Date.now()-d*864e5));
const save=(k,v)=>{try{localStorage.setItem(k,v)}catch(e){}};
const load=k=>{try{return localStorage.getItem(k)}catch(e){return null}};
const sum=a=>a.reduce((x,y)=>x+y,0);
const lastN=(a,n,off=0)=>{const L=a.length,e=Math.max(0,L-off),s=Math.max(0,L-n-off);return a.slice(s,e)};
function delta(c,p){if(!p)return`<span class="d flat">${t("noPrev")}</span>`;const v=(c-p)/p*100;return`<span class="d ${v>=0?"up":"down"}">${v>=0?"▲":"▼"} ${Math.abs(v).toFixed(1)}%</span>`}
function spark(a){if(!a.length)return"";const m=Math.max(...a),n=Math.min(...a),w=200,h=30;const p=a.map((v,i)=>`${(i/((a.length-1)||1)*w).toFixed(1)},${(h-2-(v-n)/((m-n)||1)*(h-4)).toFixed(1)}`).join(" ");return`<svg class="spark" viewBox="0 0 ${w} ${h}" preserveAspectRatio="none" aria-hidden="true"><polyline points="${p}" fill="none" stroke="var(--brand)" stroke-width="2" vector-effect="non-scaling-stroke"/></svg>`}
function trendChart(a){const W=640,H=230,L=44,B=24,m=(Math.max(...a,1))*1.1,x=i=>L+i/((a.length-1)||1)*(W-L-8),y=v=>H-B-v/m*(H-B-10);let g="";for(let i=0;i<=4;i++){const v=m*i/4;g+=`<line x1="${L}" x2="${W}" y1="${y(v)}" y2="${y(v)}" stroke="var(--line)"/><text x="${L-6}" y="${y(v)+4}" text-anchor="end">${(v/1e6).toFixed(1)}M</text>`}
let b;if(S.chart==="bar"){const bw=Math.max(2,(W-L)/(a.length||1)*.65);b=a.map((v,i)=>`<rect x="${x(i)-bw/2}" y="${y(v)}" width="${bw}" height="${H-B-y(v)}" rx="2" fill="var(--brand)"><title>${dfmt(a.length-1-i)}: ${nf(v)}</title></rect>`).join("")}else{const p=a.map((v,i)=>`${x(i)},${y(v)}`).join(" ");b=`<polygon points="${L},${H-B} ${p} ${x(a.length-1)},${H-B}" fill="var(--brand)" opacity=".14"/><polyline points="${p}" fill="none" stroke="var(--brand)" stroke-width="2.5" stroke-linejoin="round"/>`+(a.length<=31?a.map((v,i)=>`<circle cx="${x(i)}" cy="${y(v)}" r="3" fill="var(--brand)"><title>${dfmt(a.length-1-i)}: ${nf(v)}</title></circle>`).join(""):"")}
return`<svg class="chart" viewBox="0 0 ${W} ${H}" role="img" aria-label="${t("chartAlt")}">${g}${b}<text x="${L}" y="${H-6}">${dfmt(a.length-1)}</text><text x="${W}" y="${H-6}" text-anchor="end">${dfmt(0)}</text></svg>`}
const pillSt=k=>`<span class="st" style="color:${(ST[k]||ST.aw)[1]}">${t((ST[k]||ST.aw)[0])}</span>`;
const chips=(items,cur,attr)=>`<div class="chips">${items.map(([v,l])=>`<button class="pill" ${attr}="${v}" aria-pressed="${String(v)===String(cur)}">${l}</button>`).join("")}</div>`;
function table(cols,rows){return`<div class="tw"><table><thead><tr>${cols.map(c=>`<th>${t(c)}</th>`).join("")}</tr></thead><tbody>${rows.length?rows.map(r=>`<tr>${r.map(c=>`<td>${c}</td>`).join("")}</tr>`).join(""):`<tr><td colspan="${cols.length}" class="flat">${t("none")}</td></tr>`}</tbody></table></div>`}

function kpis(){
 const n=S.range;
 const c={rev:lastN(revA,n),ord:lastN(ordA,n),pend:lastN(pendA,n),deliv:lastN(delivA,n),newc:lastN(newcA,n)};
 const p={rev:lastN(revA,n,n),ord:lastN(ordA,n,n),pend:lastN(pendA,n,n),deliv:lastN(delivA,n,n),newc:lastN(newcA,n,n)};
 const rs=sum(c.rev), rp=sum(p.rev), os=sum(c.ord), op=sum(p.ord), ps=sum(c.pend), pp=sum(p.pend), ds=sum(c.deliv), dp=sum(p.deliv), ns=sum(c.newc), np=sum(p.newc);
 return[
  ["rev",tzs(rs),delta(rs,rp),c.rev],
  ["ord",nf(os),delta(os,op),c.ord],
  ["pend",nf(ps),delta(ps,pp),c.pend],
  ["deliv",nf(ds),delta(ds,dp),c.deliv],
  ["low",nf((D.lowStock||{}).count||0),`<span class="d flat">${nf((D.lowStock||{}).units||0)} ${t("units")}</span>`,null],
  ["newc",nf(ns),delta(ns,np),c.newc]
 ];
}
function overview(){
 const K=kpis(), n=S.range, cur=lastN(revA,n);
 const sc=D.status||{}; const stTotal=Object.values(sc).reduce((a,b)=>a+b,0)||1;
 const dkeys=["dl","tr","pr","pk","aw","cx","fl"];
 let off=0;const donut=dkeys.map(k=>{const s=(sc[k]||0)/stTotal;const d=`<circle cx="60" cy="60" r="46" fill="none" stroke="var(${DCOLS[k]})" stroke-width="16" stroke-dasharray="${(s*289).toFixed(2)} 289" stroke-dashoffset="${(-off*289).toFixed(2)}" transform="rotate(-90 60 60)"/>`;off+=s;return d}).join("");
 const TOP=D.top||[], mx=(TOP.length?TOP[0][1]:1)||1;
 const INV=(D.inventory||[]).filter(r=>r[2]<=r[5]);
 const DV=D.delivery||{dl:0,tr:0,fl:0}, dvSum=(DV.dl+DV.tr+DV.fl)||1;
 const dlc=DV.dl||0, trc=DV.tr||0, flc=DV.fl||0, succ=(dlc+flc)?(dlc/(dlc+flc)*100).toFixed(1):"0.0";
 const REC=(D.orders||[]).slice(0,5);
 const APPR=D.approvals||[];
 return`<div class="head"><div><h1>${t("welcome")}, ${(D.user&&D.user.name?D.user.name.split(" ")[0]:"")}</h1><p class="sub">${t("welcomeSub")}</p></div><div class="chips">${chips([[7,t("d7")],[30,t("d30")],[90,t("d90")]],S.range,"data-range")}<button class="pill solid" id="refresh">${t("refresh")}</button></div></div>
 <p class="note">${t("note")}</p>
 <div id="dash"><div class="grid kpis">${K.map(([k,v,d,s])=>`<div class="card kpi"><div class="l">${t(k)}</div><div class="v">${v}</div>${d} <span class="l">${t("vs")}</span>${s?spark(s):""}</div>`).join("")}</div>
 <div class="grid two" style="margin-top:16px"><div class="card"><header><h2>${t("trend")}</h2>${chips([["line",t("line")],["bar",t("bar")]],S.chart,"data-chart")}</header>${trendChart(cur)}</div>
 <div class="card"><header><h2>${t("byStatus")}</h2></header><div class="donut"><svg viewBox="0 0 120 120" role="img" aria-label="${t("byStatus")}">${donut}<text x="60" y="66" text-anchor="middle" style="font-size:20px;font-weight:800;fill:var(--ink)">${nf(stTotal)}</text></svg><div class="legend">${dkeys.map(k=>`<div><i style="background:var(${DCOLS[k]})"></i>${t(ST[k][0])}<b>${nf(sc[k]||0)}</b></div>`).join("")}</div></div></div></div>
 <div class="grid three" style="margin-top:16px"><div class="card"><header><h2>${t("top")}</h2></header><ul class="list">${TOP.length?TOP.map(([a,b])=>`<li><div class="row"><span>${a}</span><b>${nf(Math.round(b*n/30))}</b></div><div class="bar"><i style="width:${b/mx*100}%;background:var(--brand)"></i></div></li>`).join(""):`<li class="flat">${t("none")}</li>`}</ul></div>
 <div class="card"><header><h2>${t("alerts")}</h2></header><ul class="list">${INV.length?INV.map(r=>`<li><div class="row"><span>${r[0]}</span><b class="${r[2]<5?"down":""}">${r[2]} ${t("units")}</b></div><div class="bar"><i style="width:${Math.min(100,r[2]/(r[5]||1)*100)}%;background:${r[2]<5?"var(--bad)":"var(--warn)"}"></i></div></li>`).join(""):`<li class="flat">${t("none")}</li>`}</ul></div>
 <div class="card"><header><h2>${t("dov")}</h2></header><div class="bar" style="height:14px"><i style="width:${dlc/dvSum*100}%;background:var(--ok)"></i><i style="width:${trc/dvSum*100}%;background:var(--info)"></i><i style="width:${flc/dvSum*100}%;background:var(--bad)"></i></div><div class="legend" style="margin-top:14px"><div><i style="background:var(--ok)"></i>${t("s_dl")}<b>${nf(dlc)}</b></div><div><i style="background:var(--info)"></i>${t("s_tr")}<b>${nf(trc)}</b></div><div><i style="background:var(--bad)"></i>${t("failed")}<b>${nf(flc)}</b></div></div><p class="sub" style="margin-top:12px">${t("succ")}: <b>${succ}%</b></p></div></div>
 <div class="grid two" style="margin-top:16px"><div class="card"><header><h2>${t("recent")}</h2><button class="pill" data-go="orders">${t("orders")}</button></header>${table(["order","customer","total","status","date"],REC.map(r=>[r[0],r[1],tzs(r[3]),pillSt(r[4]),dfmt(r[5])]))}</div>
 <div class="card"><header><h2>${t("appr")}</h2></header><ul class="list">${APPR.length?APPR.map(a=>`<li><div class="row"><b>${a[0]}</b><span>${tzs(a[2])}</span></div><span class="sub">${a[1]}</span></li>`).join(""):`<li class="flat">${t("none")}</li>`}</ul><header style="margin-top:16px"><h2>${t("qa")}</h2></header><div class="qa">${[["qNew","m-new-order"],["qBook","m-add-book"],["qRecv","m-receive-stock"],["qCour","m-assign-courier"]].map(([k,id])=>`<button class="pill" data-modal="${id}">${t(k)}</button>`).join("")}</div></div></div></div>`;
}
function listView(v){
 const q=S.q.toLowerCase(),f=r=>!q||r.join(" ").toLowerCase().includes(q);let c,r;
 if(v==="orders"){c=["order","customer","items","total","status","date"];r=(D.orders||[]).filter(f).map(x=>[x[0],x[1],x[2],tzs(x[3]),pillSt(x[4]),dfmt(x[5])])}
 else if(v==="inventory"){c=["titleC","skuC","onHand","reserved","loc","reorder"];r=(D.inventory||[]).filter(f).map(x=>[x[0],x[1],`<b class="${x[2]<=x[5]?"down":""}">${x[2]}</b>`,x[3],x[4],x[5]])}
 else if(v==="delivery"){c=["order","zone","courier","status"];r=((D.delivery||{}).rows||[]).filter(f).map(x=>[x[0],x[1],x[2],pillSt(x[3])])}
 else if(v==="customers"){c=["customer","region","orders_n","spent"];r=(D.customers||[]).filter(f).map(x=>[x[0],x[1],x[2],tzs(x[3])])}
 else return`<div class="head"><h1>${t(v)}</h1></div><div class="card empty"><h2>${t("emptyT")}</h2><p>${t("emptyS")}</p></div>`;
 return`<div class="head"><h1>${t(v)}</h1></div><p class="note">${t("note")}</p><div class="card">${table(c,r)}</div>`}
/* ===================== Analytics module (Sections 1–7) ===================== */
const AN_STEPS=["today","yesterday","7d","30d","90d","this_month","last_month","this_year","custom"];
const AN_KPI_LABELS={revenue:"anRevenue",orders:"anOrdersK",completed:"anCompleted",pending:"anPendingK",aov:"anAov",newCustomers:"anNewCust"};
const AN_STATUS_OPTS=[["all","anAll"],["aw","s_aw"],["pr","s_pr"],["pk","s_pk"],["tr","s_tr"],["dl","s_dl"],["cx","s_cx"],["fl","s_fl"]];
const AN_STATUS_COLORS={aw:"#B87000",pr:"#3E7CA8",pk:"#E8870E",tr:"#0E9AA7",dl:"#2E8B4A",cx:"#C23B2E",fl:"#8E5AA8"};
const AN_PAY_LABELS={paid:"pPaid",pending:"pPending",failed:"pFailed",refunded:"pRefunded"};
const AN_PAY_COLORS={paid:"#2E8B4A",pending:"#B87000",failed:"#C23B2E",refunded:"#3E7CA8"};
const AN_FUNNEL_KEYS=["fPlaced","fPaid","fDispatched","fDelivered"];
const AN_TABLE_COLS=[["title","colTitle"],["category","colCategory"],["orders","colOrders"],["units","colUnits"],["revenue","colRevenue"],["completed","colCompleted"],["pending","colPending"],["failed","colFailed"],["share","colShare"],["growth","colGrowth"]];
const AN_SEARCH_ICON='<svg class="i" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4-4"/></svg>';
const A={data:D.analytics||null,range:(D.analytics&&D.analytics.filters.range)||"30d",from:(D.analytics&&D.analytics.filters.from)||"",to:(D.analytics&&D.analytics.filters.to)||"",status:"all",category:"all",granularity:"auto",compare:true,chart:"area",loading:false,error:false,table:{sort:"revenue",dir:"desc",page:1,per:10,q:""},timer:null};
function whenAnalytics(cb){if(window.NSAnalytics){cb(window.NSAnalytics);return}window.addEventListener("ns:analytics-ready",()=>{if(window.NSAnalytics)cb(window.NSAnalytics)},{once:true})}
const anStatusLabel=k=>t((ST[k]&&ST[k][0])||"s_aw");
function anDelta(delta){if(delta===null||delta===undefined)return '<span class="an-trend flat">— '+t("anVs")+'</span>';const up=delta>=0;return '<span class="an-trend '+(up?"up":"down")+'">'+(up?"▲":"▼")+' '+Math.abs(delta).toFixed(1)+'% <span class="flat">'+t("anVs")+'</span></span>'}
function catSlug(name){const cats=(A.data&&A.data.options&&A.data.options.categories)||[];const c=cats.find(x=>x.name===name);return c?c.slug:null}

async function loadAnalytics(fresh){
 A.loading=true;A.error=false;render();
 const p=new URLSearchParams({range:A.range,status:A.status,category:A.category,granularity:A.granularity,compare:A.compare?1:0});
 if(A.range==="custom"){if(A.from)p.set("from",A.from);if(A.to)p.set("to",A.to)}
 if(fresh)p.set("_",String(Date.now()));
 try{
  const res=await fetch(ANALYTICS_URL+"?"+p.toString(),{headers:{Accept:"application/json","X-Requested-With":"XMLHttpRequest"}});
  if(!res.ok)throw new Error("HTTP "+res.status);
  A.data=await res.json();
  A.from=A.data.filters.from;A.to=A.data.filters.to;
 }catch(err){A.error=true}
 A.loading=false;render();
}
function debounceAnalytics(){clearTimeout(A.timer);A.timer=setTimeout(()=>loadAnalytics(),420)}

function anToolbar(){
 const cats=(A.data&&A.data.options&&A.data.options.categories)||[];
 return '<div class="an-toolbar">'
 +'<label class="an-field"><span>'+t("anPeriod")+'</span><select class="an-select" id="an-range">'+AN_STEPS.map(s=>'<option value="'+s+'" '+(s===A.range?"selected":"")+'>'+t("r_"+s)+'</option>').join("")+'</select></label>'
 +(A.range==="custom"?'<label class="an-field"><span>'+t("anFrom")+'</span><input type="date" class="an-input" id="an-from" value="'+A.from+'"></label><label class="an-field"><span>'+t("anTo")+'</span><input type="date" class="an-input" id="an-to" value="'+A.to+'"></label>':"")
 +'<label class="an-field"><span>'+t("anStatus")+'</span><select class="an-select" id="an-status">'+AN_STATUS_OPTS.map(o=>'<option value="'+o[0]+'" '+(o[0]===A.status?"selected":"")+'>'+t(o[1])+'</option>').join("")+'</select></label>'
 +'<label class="an-field"><span>'+t("anCategory")+'</span><select class="an-select" id="an-category"><option value="all" '+(A.category==="all"?"selected":"")+'>'+t("anAll")+'</option>'+cats.map(c=>'<option value="'+c.slug+'" '+(c.slug===A.category?"selected":"")+'>'+c.name+'</option>').join("")+'</select></label>'
 +'<label class="an-field"><span>'+t("anCompare")+'</span><div class="an-seg"><button data-an-compare="1" aria-pressed="'+A.compare+'">'+t("anOn")+'</button><button data-an-compare="0" aria-pressed="'+(!A.compare)+'">'+t("anOff")+'</button></div></label>'
 +'<span class="an-grow"></span><div class="an-actions"><button class="pill" id="an-reset">'+t("anReset")+'</button><button class="pill" id="an-refresh">'+t("refresh")+'</button><button class="pill solid" id="an-export">'+t("anExport")+'</button></div>'
 +'</div>';
}
function anKpiCard(k){
 const val=k.format==="currency"?tzs(k.value):nf(k.value);
 const prev=k.format==="currency"?tzs(k.prev):nf(k.prev);
 const ctx=(k.key==="newCustomers"&&k.completionRate!=null)?(nf(k.completionRate)+"% "+t("anCompleted")):(t("anPrevious")+": "+prev);
 return '<div class="card an-kpi"><span class="lbl">'+t(AN_KPI_LABELS[k.key]||k.label)+'</span><span class="val">'+val+'</span><div class="foot">'+anDelta(k.delta)+'<span class="an-hint">'+ctx+'</span></div>'+(k.spark&&k.spark.length?spark(k.spark):"")+'</div>';
}
function anKpis(){
 const list=(A.data&&A.data.kpis)||[];
 if(!list.length)return '<div class="grid an-kpis">'+Array.from({length:6}).map(()=>'<div class="card"><div class="an-skel" style="height:84px"></div></div>').join("")+'</div>';
 return '<div class="grid an-kpis">'+list.map(anKpiCard).join("")+'</div>';
}
function anTrendSection(){
 const tr=(A.data&&A.data.trend)||{labels:[]};
 const has=tr.labels&&tr.labels.length;
 return '<div class="an-grid an-2"><div class="card an-chartcard"><header><h2>'+t("anTrendTitle")+'</h2><div class="an-seg"><button data-an-chart="area" aria-pressed="'+(A.chart==="area")+'">'+t("anArea")+'</button><button data-an-chart="line" aria-pressed="'+(A.chart==="line")+'">'+t("anLine")+'</button><button data-an-chart="bar" aria-pressed="'+(A.chart==="bar")+'">'+t("anBar")+'</button></div></header><div id="an-trend" class="ac" role="img" aria-label="'+t("anTrendTitle")+'">'+(has?"":'<div class="an-state">'+t("anNoData")+'</div>')+'</div></div>'
 +'<div class="card an-chartcard"><header><h2>'+t("anFunnel")+'</h2></header><div id="an-funnel" class="ac" role="img" aria-label="'+t("anFunnel")+'"></div></div></div>';
}
function anDistSection(){
 return '<div class="an-grid an-3">'
 +'<div class="card an-chartcard"><header><h2>'+t("anByStatus")+'</h2></header><div id="an-status" class="ac" role="img" aria-label="'+t("anByStatus")+'"></div></div>'
 +'<div class="card an-chartcard"><header><h2>'+t("anByPayment")+'</h2></header><div id="an-payment" class="ac" role="img" aria-label="'+t("anByPayment")+'"></div></div>'
 +'<div class="card an-chartcard"><header><h2>'+t("anByCategory")+'</h2></header><div id="an-cat-dist" class="ac" role="img" aria-label="'+t("anByCategory")+'"></div></div>'
 +'</div>';
}
function anCompareBlock(titleKey,block){
 if(!block)return "";
 const d=block.delta||{};
 const chip=v=>(v===null||v===undefined)?'<span class="an-trend flat">—</span>':'<span class="an-trend '+(v>=0?"up":"down")+'">'+(v>=0?"▲":"▼")+' '+Math.abs(v).toFixed(1)+'%</span>';
 return '<div class="an-mini" style="margin-bottom:14px"><div class="box"><div class="lbl">'+t(titleKey)+'</div><div class="val">'+tzs(block.current.revenue)+'</div>'+chip(d.revenue)+'</div><div class="box"><div class="lbl">'+t("anOrdersK")+'</div><div class="val">'+nf(block.current.orders)+'</div>'+chip(d.orders)+'</div></div>';
}
function anCompareSection(){
 const c=A.data&&A.data.comparison;
 return '<div class="an-grid an-2"><div class="card an-chartcard"><header><h2>'+t("anCatCompare")+'</h2></header><div id="an-cat-compare" class="ac" role="img" aria-label="'+t("anCatCompare")+'"></div></div>'
 +(c?'<div class="card"><header><h2>'+t("anComp")+'</h2></header>'+anCompareBlock("anMoM",c.mom)+anCompareBlock("anYoY",c.yoy)+'</div>':"")
 +'</div>'
 +'<div class="an-grid an-2"><div class="card an-chartcard"><header><h2>'+t("anRegions")+'</h2></header><div id="an-regions" class="ac" role="img" aria-label="'+t("anRegions")+'"></div></div>'
 +'<div class="card an-chartcard"><header><h2>'+t("anDrivers")+'</h2></header><div id="an-drivers" class="ac" role="img" aria-label="'+t("anDrivers")+'"></div></div></div>';
}
function anActivitySection(){
 const a=A.data&&A.data.activity;
 if(!a)return "";
 const box=(k,v,s)=>'<div class="box"><div class="lbl">'+t(k)+'</div><div class="val">'+v+'</div><div class="an-hint">'+s+'</div></div>';
 return '<div class="an-grid an-2"><div class="card an-chartcard"><header><h2>'+t("anHeat")+'</h2></header><div id="an-heat" class="ac" role="img" aria-label="'+t("anHeat")+'"></div></div>'
 +'<div class="card"><header><h2>'+t("anActivity")+'</h2></header><div class="an-mini">'
 +box("anPeakHour",a.peakHour.label,nf(a.peakHour.value)+" "+t("anOrdersK"))
 +box("anPeakDay",a.peakDay.label,nf(a.peakDay.value)+" "+t("anOrdersK"))
 +box("anBusiest",a.peakDate.label,nf(a.peakDate.value)+" "+t("anOrdersK"))
 +box("anLast7",nf(a.recent7),anDelta(a.recentDelta))
 +'</div></div></div>';
}
function anRows(){
 const rows=(A.data&&A.data.table&&A.data.table.rows)||[];
 const q=A.table.q.trim().toLowerCase();
 let list=rows.filter(r=>!q||(r.title+" "+r.category).toLowerCase().indexOf(q)>-1);
 const sort=A.table.sort,dir=A.table.dir;
 list=list.slice().sort((x,y)=>{let a=x[sort],b=y[sort];if(a===null||a===undefined)a=-Infinity;if(b===null||b===undefined)b=-Infinity;if(typeof a==="string"||typeof b==="string"){return dir==="asc"?String(a).localeCompare(String(b)):String(b).localeCompare(String(a))}return dir==="asc"?a-b:b-a});
 const per=A.table.per,pages=Math.max(1,Math.ceil(list.length/per));
 A.table.page=Math.min(Math.max(1,A.table.page),pages);
 const start=(A.table.page-1)*per;
 return {list:list,total:list.length,pages:pages,start:start,page:list.slice(start,start+per)};
}
function anTbodyInner(){
 const s=anRows();
 if(!s.page.length)return '<tr><td colspan="'+AN_TABLE_COLS.length+'" class="flat">'+t("none")+'</td></tr>';
 return s.page.map(r=>'<tr><td>'+r.title+'</td><td>'+r.category+'</td><td>'+nf(r.orders)+'</td><td>'+nf(r.units)+'</td><td>'+tzs(r.revenue)+'</td><td>'+nf(r.completed)+'</td><td>'+nf(r.pending)+'</td><td>'+nf(r.failed)+'</td><td>'+r.share+'%</td><td>'+(r.growth===null?'<span class="flat">—</span>':'<span class="d '+(r.growth>=0?"up":"down")+'">'+(r.growth>=0?"▲":"▼")+' '+Math.abs(r.growth).toFixed(1)+'%</span>')+'</td></tr>').join("");
}
function anTheadInner(){
 const sort=A.table.sort,dir=A.table.dir;
 return AN_TABLE_COLS.map(c=>'<th class="an-sort" data-an-sort="'+c[0]+'" data-dir="'+(sort===c[0]?dir:"")+'">'+t(c[1])+'</th>').join("");
}
function anTableMeta(){
 const s=anRows();
 return {count:t("anShowing")+" "+(s.total?s.start+1:0)+"–"+(s.start+s.page.length)+" "+t("anOf")+" "+s.total+" "+t("anRows"),pager:'<button data-an-page="prev" '+(A.table.page<=1?"disabled":"")+'>‹</button><span>'+A.table.page+' / '+s.pages+'</span><button data-an-page="next" '+(A.table.page>=s.pages?"disabled":"")+'>›</button>'};
}
function anTable(){
 const meta=anTableMeta();
 return '<div class="card" style="margin-top:16px"><header><h2>'+t("anTable")+'</h2><span class="an-hint">'+t("anTableHint")+'</span></header>'
 +'<div class="an-tablectl"><label class="an-search">'+AN_SEARCH_ICON+'<input id="an-search" type="search" placeholder="'+t("anSearch")+'" value="'+A.table.q+'"></label><span class="an-hint" id="an-count">'+meta.count+'</span></div>'
 +'<div class="tw"><table><thead><tr id="an-thead">'+anTheadInner()+'</tr></thead><tbody id="an-tbody">'+anTbodyInner()+'</tbody></table></div>'
 +'<div class="an-pager" id="an-pager">'+meta.pager+'</div></div>';
}
function renderTableParts(){
 const th=document.getElementById("an-thead");if(th)th.innerHTML=anTheadInner();
 const tb=document.getElementById("an-tbody");if(tb)tb.innerHTML=anTbodyInner();
 const meta=anTableMeta();
 const pg=document.getElementById("an-pager");if(pg)pg.innerHTML=meta.pager;
 const ct=document.getElementById("an-count");if(ct)ct.textContent=meta.count;
}
function dashboardView(){
 const sec='<div class="head" style="margin-top:30px"><div><h2>'+t("analytics")+'</h2><p class="sub">'+t("anSub")+'</p></div></div>';
 let body;
 if(A.loading)body='<div class="grid an-kpis">'+Array.from({length:6}).map(()=>'<div class="card"><div class="an-skel" style="height:84px"></div></div>').join("")+'</div><div class="an-grid an-2"><div class="card"><div class="an-skel"></div></div><div class="card"><div class="an-skel"></div></div></div>';
 else if(A.error||!A.data)body='<div class="card an-state"><b>'+t("anError")+'</b><p>'+t("anErrorSub")+'</p><p style="margin-top:12px"><button class="pill solid" id="an-retry">'+t("anRetry")+'</button></p></div>';
 else body=anKpis()+anTrendSection()+anDistSection()+anCompareSection()+anActivitySection()+anTable()+'<p class="an-hint" style="margin-top:12px">'+t("anDrillHint")+'</p>';
 return overview()+sec+anToolbar()+body;
}
function mountAnalytics(){
 if(A.loading||A.error||!A.data)return;
 whenAnalytics(NS=>{
  NS.destroyAll();
  const d=A.data, tr=d.trend||{};
  const series=[{name:t("anOrdersK"),data:tr.orders||[]},{name:t("anRevenue"),data:tr.revenue||[],yaxis:1,money:true}];
  if(A.compare&&tr.compare&&(tr.prevOrders||[]).length)series.push({name:t("anPrevOrders"),data:tr.prevOrders,dash:true});
  const trendEl=document.getElementById("an-trend");
  if(trendEl&&(tr.labels||[]).length){
   const o=(A.chart==="bar"?NS.bar:A.chart==="area"?NS.area:NS.line)({categories:tr.labels,series:series,height:320,zoom:true});
   o.stroke.dashArray=series.map(s=>s.dash?6:0);
   NS.mount(trendEl,o);
  }
  const sd=d.distributions&&d.distributions.status, statusEl=document.getElementById("an-status");
  if(statusEl&&sd){const ch=NS.mount(statusEl,NS.donut({labels:sd.keys.map(anStatusLabel),values:sd.counts,colors:sd.keys.map(k=>AN_STATUS_COLORS[k]||"#8E8E8E"),total:sd.total,height:280,valueFormatter:v=>nf(v)}));NS.on(ch,"dataPointSelection",(e,ctx,cfg)=>{const k=sd.keys[cfg.dataPointIndex];if(k){A.status=k;A.table.page=1;loadAnalytics()}})}
  const pd=d.distributions&&d.distributions.payment, payEl=document.getElementById("an-payment");
  if(payEl&&pd)NS.mount(payEl,NS.donut({labels:pd.keys.map(k=>t(AN_PAY_LABELS[k]||k)),values:pd.counts,colors:pd.keys.map(k=>AN_PAY_COLORS[k]||"#8E8E8E"),height:280}));
  const cd=d.distributions&&d.distributions.categories, catEl=document.getElementById("an-cat-dist");
  if(catEl&&cd&&cd.labels.length){const ch=NS.mount(catEl,NS.hbar({categories:cd.labels,series:[{name:t("colRevenue"),data:cd.revenue,money:true}],height:Math.max(260,cd.labels.length*36)}));NS.on(ch,"dataPointSelection",(e,ctx,cfg)=>{const slug=catSlug(cd.labels[cfg.dataPointIndex]);if(slug){A.category=slug;A.table.page=1;loadAnalytics()}})}
  const cc=d.comparison&&d.comparison.categories, ccEl=document.getElementById("an-cat-compare");
  if(ccEl&&cc&&cc.labels.length)NS.mount(ccEl,NS.grouped({categories:cc.labels,series:[{name:t("anCurrent"),data:cc.current,money:true},{name:t("anPrevious"),data:cc.previous,money:true}],height:300}));
  const rg=d.regions, rgEl=document.getElementById("an-regions");
  if(rgEl&&rg&&rg.labels.length)NS.mount(rgEl,NS.hbar({categories:rg.labels,series:[{name:t("anOrdersK"),data:rg.orders}],height:Math.max(240,rg.labels.length*34)}));
  const hm=d.activity&&d.activity.heatmap, hmEl=document.getElementById("an-heat");
  if(hmEl&&hm)NS.mount(hmEl,NS.heatmap({days:hm.days,hours:hm.hours,matrix:hm.matrix,height:320}));
  const fn=d.funnel, fnEl=document.getElementById("an-funnel");
  if(fnEl&&fn&&fn.values)NS.mount(fnEl,NS.funnel({stages:(fn.stages||[]).map((s,i)=>t(AN_FUNNEL_KEYS[i]||s)),values:fn.values,height:300}));
  const dv=d.activity&&d.activity.drivers, dvEl=document.getElementById("an-drivers");
  if(dvEl&&dv&&dv.length)NS.mount(dvEl,NS.stacked({categories:dv.map(x=>x.name),series:[{name:t("anAssigned"),data:dv.map(x=>x.assigned)},{name:t("anDeliveredLbl"),data:dv.map(x=>x.delivered)}],horizontal:true,height:Math.max(240,dv.length*40)}));
 });
}
function anExportCsv(){
 const s=anRows(),NS=window.NSAnalytics;
 if(!NS)return;
 const cols=AN_TABLE_COLS.map(c=>({key:c[0],label:t(c[1])}));
 NS.exportCsv("analytics-"+A.range+"-"+new Date().toISOString().slice(0,10)+".csv",cols,s.list);
 toast(t("anExported"),1);
}
/* ===================== Catalogue module ===================== */
const CAT_CSRF=()=>{const m=document.querySelector('meta[name=csrf-token]');return m?m.content:""};
const CAT_STOCK_OPTS=[["all","anAll"],["in_stock","catStockIn"],["low","catStockLow"],["out","catStockOut"]];
const CAT_STATUS_LABELS={draft:"stDraft",review:"stReview",approved:"stApproved",published:"stPublished",scheduled:"stScheduled",unpublished:"stUnpublished",archived:"stArchived"};
const CAT_AVAIL_LABELS={in_stock:"avInStock",low_stock:"avLowStock",out_of_stock:"avOutOfStock",pre_order:"avPreOrder",coming_soon:"avComingSoon",discontinued:"avDiscontinued"};
const CAT_STATUS_TONE={published:"var(--ok)",approved:"var(--info)",review:"var(--warn)",scheduled:"var(--info)",draft:"var(--muted)",unpublished:"var(--warn)",archived:"var(--bad)"};
const CAT_COLS=[["title","catColTitle"],["sku","catColSku"],["author","catColAuthor"],["category","catColCategory"],["price","catColPrice"],["stock","catColStock"],["status","catColStatus"],["updated","catColUpdated"]];
const CAT_EDIT_ICON='<svg class="i" viewBox="0 0 24 24"><path d="M4 20h4l10-10-4-4L4 16zM14 6l4 4"/></svg>';
const CAT_DEL_ICON='<svg class="i" viewBox="0 0 24 24"><path d="M4 7h16M9 7V5h6v2M7 7l1 13h8l1-13M10 11v6M14 11v6"/></svg>';
const C={data:null,loading:false,error:false,submitting:false,timer:null,pendingDelete:null,
 filters:{q:"",category:"all",status:"all",stock:"all",sort:"updated",dir:"desc",page:1,per:12}};
const esc=s=>String(s==null?"":s).replace(/[&<>"']/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]));
const dfmtIso=iso=>{if(!iso)return"—";const d=new Date(iso);return isNaN(d)?"—":new Intl.DateTimeFormat(S.lang==="sw"?"sw-TZ":"en-GB",{day:"numeric",month:"short",year:"2-digit"}).format(d)};
const catFind=id=>((C.data&&C.data.rows)||[]).find(r=>String(r.id)===String(id));
const catStatusPill=s=>`<span class="st" style="color:${CAT_STATUS_TONE[s]||"var(--muted)"}">${esc(t(CAT_STATUS_LABELS[s]||s))}</span>`;
function syncCatControls(){
 [["cat-q",C.filters.q],["cat-category",C.filters.category],["cat-status",C.filters.status],["cat-stock",C.filters.stock],["cat-per",C.filters.per]].forEach(([id,val])=>{const el=document.getElementById(id);if(el)el.value=val});
}
function renderCatalogueParts(){const b=document.getElementById("cat-body");if(b)b.innerHTML=catBody()}
async function loadCatalogue(fresh){
 C.loading=true;C.error=false;
 if(!C.data)renderCatalogueParts();
 const f=C.filters,p=new URLSearchParams();
 if(f.q)p.set("q",f.q);
 p.set("category",f.category);p.set("status",f.status);p.set("stock",f.stock);
 p.set("sort",f.sort);p.set("dir",f.dir);p.set("per",f.per);p.set("page",f.page);
 if(fresh)p.set("_",String(Date.now()));
 try{
  const res=await fetch(CATALOGUE.data+"?"+p.toString(),{headers:{Accept:"application/json","X-Requested-With":"XMLHttpRequest"}});
  if(!res.ok)throw new Error("HTTP "+res.status);
  const json=await res.json();
  const first=!C.data;
  C.data=json;C.error=false;C.loading=false;
  if(first)render();else renderCatalogueParts();
  return;
 }catch(err){C.error=true}
 C.loading=false;renderCatalogueParts();
}
function debounceCatalogue(){clearTimeout(C.timer);C.timer=setTimeout(()=>loadCatalogue(),420)}
function maybeLoadCatalogue(){if(!C.data&&!C.loading)loadCatalogue()}
function catKpis(){
 const s=C.data.summary||{};
 const cards=[["catTotal",nf(s.total),"var(--ink)"],["catPublished",nf(s.published),"var(--ok)"],["catLow",nf(s.low),"var(--warn)"],["catOut",nf(s.out),"var(--bad)"],["catUnits",nf(s.units),"var(--ink)"]];
 return '<div class="grid an-kpis" style="margin-bottom:16px">'+cards.map(([k,v,c])=>'<div class="card an-kpi"><span class="lbl">'+t(k)+'</span><span class="val" style="color:'+c+'">'+v+'</span></div>').join("")+'</div>';
}
function catToolbar(){
 const cats=(C.data&&C.data.options&&C.data.options.categories)||[];
 const statuses=(C.data&&C.data.options&&C.data.options.statuses)||Object.keys(CAT_STATUS_LABELS);
 const f=C.filters,canAdd=!C.data||C.data.can.create;
 return '<div class="an-toolbar">'
  +'<label class="an-field" style="flex:1;min-width:210px"><span>'+t("anSearch")+'</span><input class="an-input" id="cat-q" type="search" value="'+esc(f.q)+'" placeholder="'+t("catSearchPh")+'"></label>'
  +'<label class="an-field"><span>'+t("anCategory")+'</span><select class="an-select" id="cat-category"><option value="all"'+(f.category==="all"?" selected":"")+'>'+t("anAll")+'</option>'+cats.map(c=>'<option value="'+esc(c.slug)+'"'+(c.slug===f.category?" selected":"")+'>'+esc(c.name)+'</option>').join("")+'</select></label>'
  +'<label class="an-field"><span>'+t("anStatus")+'</span><select class="an-select" id="cat-status"><option value="all"'+(f.status==="all"?" selected":"")+'>'+t("anAll")+'</option>'+statuses.map(s=>'<option value="'+s+'"'+(s===f.status?" selected":"")+'>'+esc(t(CAT_STATUS_LABELS[s]||s))+'</option>').join("")+'</select></label>'
  +'<label class="an-field"><span>'+t("catStock")+'</span><select class="an-select" id="cat-stock">'+CAT_STOCK_OPTS.map(o=>'<option value="'+o[0]+'"'+(o[0]===f.stock?" selected":"")+'>'+t(o[1])+'</option>').join("")+'</select></label>'
  +'<label class="an-field"><span>'+t("catRowsLbl")+'</span><select class="an-select" id="cat-per">'+[12,24,48].map(n=>'<option value="'+n+'"'+(n===f.per?" selected":"")+'>'+n+'</option>').join("")+'</select></label>'
  +'<span class="an-grow"></span>'
  +'<div class="an-actions"><button class="pill" id="cat-reset">'+t("anReset")+'</button><button class="pill" id="cat-export">'+t("anExport")+'</button><button class="pill" id="cat-refresh">'+t("refresh")+'</button>'+(canAdd?'<button class="pill solid" id="cat-add">'+t("catNew")+'</button>':"")+'</div>'
  +'</div>';
}
function catTable(){
 const rows=(C.data&&C.data.rows)||[],meta=(C.data&&C.data.meta)||{page:1,per:12,total:0,lastPage:1},can=(C.data&&C.data.can)||{};
 const head=CAT_COLS.map(c=>'<th class="an-sort" data-cat-sort="'+c[0]+'" data-dir="'+(C.filters.sort===c[0]?C.filters.dir:"")+'">'+t(c[1])+'</th>').join("")+'<th style="text-align:right">'+t("catColActions")+'</th>';
 const body=rows.length?rows.map(r=>{
  const low=r.stock<=r.minStock;
  const price=r.salePrice!=null?('<b>'+tzs(r.effective)+'</b> <s class="cat-sub">'+tzs(r.price)+'</s>'):tzs(r.price);
  const acts=(can.update?'<button class="row-act" data-cat-edit="'+r.id+'" aria-label="'+t("catEdit")+'" title="'+t("catEdit")+'">'+CAT_EDIT_ICON+'</button>':"")+(can.delete?'<button class="row-act danger" data-cat-del="'+r.id+'" aria-label="'+t("catDelete")+'" title="'+t("catDelete")+'">'+CAT_DEL_ICON+'</button>':"");
  return '<tr><td><span class="cat-name">'+esc(r.title)+'</span>'+(r.subtitle?'<span class="cat-sub">'+esc(r.subtitle)+'</span>':"")+'</td>'
   +'<td>'+esc(r.sku)+'</td><td>'+esc(r.author||"—")+'</td><td>'+esc(r.category||"—")+'</td>'
   +'<td>'+price+'</td><td class="'+(low?"cat-low":"")+'">'+nf(r.stock)+'</td>'
   +'<td>'+catStatusPill(r.status)+'</td><td>'+dfmtIso(r.updatedAt)+'</td>'
   +'<td><div class="cat-actions">'+acts+'</div></td></tr>';
 }).join(""):'<tr><td colspan="9" class="flat">'+t("none")+'</td></tr>';
 const start=meta.total?((meta.page-1)*meta.per+1):0,end=Math.min(meta.page*meta.per,meta.total),last=meta.lastPage||1;
 return '<div class="tw"><table><thead><tr>'+head+'</tr></thead><tbody>'+body+'</tbody></table></div>'
  +'<div class="an-pager"><span>'+t("anShowing")+' '+start+'–'+end+' '+t("anOf")+' '+meta.total+' '+t("anRows")+'</span><button data-cat-page="prev" '+(meta.page<=1?"disabled":"")+'>‹</button><span>'+meta.page+' / '+last+'</span><button data-cat-page="next" '+(meta.page>=last?"disabled":"")+'>›</button></div>';
}
function catBody(){
 if(C.error)return '<div class="card an-state"><b>'+t("anError")+'</b><p>'+t("anErrorSub")+'</p><p style="margin-top:12px"><button class="pill solid" id="cat-retry">'+t("anRetry")+'</button></p></div>';
 if(!C.data)return '<div class="grid an-kpis" style="margin-bottom:16px">'+Array.from({length:5}).map(()=>'<div class="card"><div class="an-skel" style="height:84px"></div></div>').join("")+'</div><div class="card"><div class="an-skel"></div></div>';
 return catKpis()+'<div class="card">'+catTable()+'</div>';
}
function catView(){
 return '<div class="head"><h1>'+t("catalogue")+'</h1><p class="sub">'+t("catSub")+'</p></div>'+catToolbar()+'<div id="cat-body">'+catBody()+'</div>';
}
function fillRelSelect(f,name,items,value,emptyLabel){
 const el=f.elements.namedItem(name);if(!el)return;
 el.innerHTML=(emptyLabel?'<option value="">'+esc(emptyLabel)+'</option>':"")+(items||[]).map(o=>'<option value="'+o.id+'"'+(String(o.id)===String(value)?" selected":"")+'>'+esc(o.name)+'</option>').join("");
}
function fillEnumSelect(f,name,items,value,labels){
 const el=f.elements.namedItem(name);if(!el)return;
 el.innerHTML=(items||[]).map(s=>'<option value="'+s+'"'+(s===value?" selected":"")+'>'+esc(t(labels[s]||s))+'</option>').join("");
}
function catImgPreview(pos,src){
 const box=document.querySelector('[data-img-preview="'+pos+'"]'),img=document.querySelector('[data-img-thumb="'+pos+'"]');
 if(!box||!img)return;
 if(src){img.src=src;box.hidden=false}else{img.removeAttribute("src");box.hidden=true}
}
function catImgUrl(pos){
 const el=document.querySelector('[data-img-url="'+pos+'"]');
 return el?el.value.trim():"";
}
function catImgFromFile(pos){
 const el=document.querySelector('[data-img-file="'+pos+'"]'),nameEl=document.querySelector('[data-img-name="'+pos+'"]');
 const file=el&&el.files?el.files[0]:null;
 if(nameEl)nameEl.textContent=file?file.name:t("mNoFile");
 catImgPreview(pos,file?URL.createObjectURL(file):catImgUrl(pos));
}
function catImgReset(){
 ["front","back"].forEach(pos=>{const n=document.querySelector('[data-img-name="'+pos+'"]');if(n)n.textContent=t("mNoFile");catImgPreview(pos,"")});
}
function openCatalogueForm(book){
 const f=document.querySelector("[data-catalogue-form]");if(!f)return;
 const o=(C.data&&C.data.options)||{authors:[],categories:[],publishers:[],statuses:Object.keys(CAT_STATUS_LABELS),availabilities:Object.keys(CAT_AVAIL_LABELS)};
 const set=(n,v)=>{const el=f.elements.namedItem(n);if(el)el.value=v==null?"":v};
 const chk=(n,v)=>{const el=f.elements.namedItem(n);if(el)el.checked=!!v};
 f.reset();
 catImgReset();
 set("id",book?book.id:"");
 set("title",book?book.title:"");
 set("subtitle",book?book.subtitle:"");
 set("sku",book?book.sku:"");
 set("isbn",book?book.isbn:"");
 set("price",book?book.price:"");
 set("sale_price",book&&book.salePrice!=null?book.salePrice:"");
 set("cost_price",book?book.cost:"");
 set("stock",book?book.stock:0);
 set("language",book?(book.language||"English"):"English");
 set("description",book?book.description:"");
 set("front_image_url",book&&book.frontImage?book.frontImage:"");
 set("back_image_url",book&&book.backImage?book.backImage:"");
 chk("is_featured",book?book.featured:false);
 chk("is_bestseller",book?book.bestseller:false);
 chk("is_new_arrival",book?book.newArrival:false);
 catImgPreview("front",book&&book.frontImage?book.frontImage:"");
 catImgPreview("back",book&&book.backImage?book.backImage:"");
 fillRelSelect(f,"author_id",o.authors,book?book.authorId:"",t("catNone"));
 fillRelSelect(f,"category_id",o.categories,book?book.categoryId:"",t("catNone"));
 fillRelSelect(f,"publisher_id",o.publishers,book?book.publisherId:"",t("catNone"));
 fillEnumSelect(f,"status",o.statuses,book?book.status:"draft",CAT_STATUS_LABELS);
 fillEnumSelect(f,"availability",o.availabilities,book?book.availability:"in_stock",CAT_AVAIL_LABELS);
 const h=f.closest(".modal").querySelector("h2");if(h)h.textContent=t(book?"mEditBook":"mAddBook");
 const err=f.querySelector("[data-cat-error]");if(err){err.hidden=true;err.textContent=""}
 openModal("m-add-book");
}
function catFormError(f,msg){const el=f.querySelector("[data-cat-error]");if(el){el.textContent=msg;el.hidden=false}}
async function submitCatalogue(f){
 if(C.submitting)return;
 const g=n=>{const el=f.elements.namedItem(n);return el?String(el.value||"").trim():""};
 const box=n=>{const el=f.elements.namedItem(n);return el?!!el.checked:false};
 const id=g("id");
 const url=id?CATALOGUE.item.replace("__ID__",id):CATALOGUE.store;
 const fd=new FormData(),put=(k,v)=>{if(v!=null&&v!=="")fd.append(k,v)};
 put("title",g("title"));put("subtitle",g("subtitle"));put("sku",g("sku"));put("isbn",g("isbn"));
 put("author_id",g("author_id"));put("category_id",g("category_id"));put("publisher_id",g("publisher_id"));
 put("price",g("price")||"0");put("sale_price",g("sale_price"));put("cost_price",g("cost_price")||"0");
 put("stock",g("stock"));put("status",g("status"));put("availability",g("availability"));
 put("language",g("language"));put("description",g("description"));
 put("front_image_url",g("front_image_url"));put("back_image_url",g("back_image_url"));
 const ff=f.elements.namedItem("front_image_file");if(ff&&ff.files&&ff.files[0])fd.append("front_image_file",ff.files[0]);
 const bf=f.elements.namedItem("back_image_file");if(bf&&bf.files&&bf.files[0])fd.append("back_image_file",bf.files[0]);
 fd.append("is_featured",box("is_featured")?"1":"0");
 fd.append("is_bestseller",box("is_bestseller")?"1":"0");
 fd.append("is_new_arrival",box("is_new_arrival")?"1":"0");
 if(id)fd.append("_method","PUT");
 C.submitting=true;
 const btn=f.querySelector("[type=submit]");if(btn)btn.disabled=true;
 try{
  const res=await fetch(url,{method:"POST",headers:{Accept:"application/json","X-Requested-With":"XMLHttpRequest","X-CSRF-TOKEN":CAT_CSRF()},body:fd});
  if(res.status===422){const j=await res.json();const e=j&&j.errors?Object.values(j.errors)[0]:null;catFormError(f,e&&e[0]?e[0]:t("catInvalid"));return}
  if(res.status===403){catFormError(f,t("catForbidden"));return}
  if(!res.ok)throw new Error("HTTP "+res.status);
  closeModal(f.closest(".overlay"));f.reset();catImgReset();
  toast(t(id?"catUpdated":"catCreated"),1);
  C.data=null;await loadCatalogue(true);
 }catch(err){catFormError(f,t("catError"))}
 finally{C.submitting=false;if(btn)btn.disabled=false}
}
function confirmCatalogueDelete(book){
 C.pendingDelete=book;
 const el=document.getElementById("m-confirm-text");if(el)el.textContent=t("catConfirmMsg").replace("{title}",book.title);
 openModal("m-confirm");
}
async function deleteCatalogue(book){
 try{
  const res=await fetch(CATALOGUE.item.replace("__ID__",book.id),{method:"DELETE",headers:{Accept:"application/json","X-Requested-With":"XMLHttpRequest","X-CSRF-TOKEN":CAT_CSRF()}});
  if(res.status===403){toast(t("catForbidden"));return}
  if(!res.ok)throw new Error("HTTP "+res.status);
  toast(t("catDeleted"),1);
  C.data=null;await loadCatalogue(true);
 }catch(err){toast(t("catError"))}
}
async function catExport(){
 const f=C.filters,p=new URLSearchParams();
 if(f.q)p.set("q",f.q);
 p.set("category",f.category);p.set("status",f.status);p.set("stock",f.stock);p.set("sort",f.sort);p.set("dir",f.dir);p.set("per",f.per);p.set("page",1);p.set("export",1);
 try{
  const res=await fetch(CATALOGUE.data+"?"+p.toString(),{headers:{Accept:"application/json","X-Requested-With":"XMLHttpRequest"}});
  if(!res.ok)throw new Error("HTTP "+res.status);
  const json=await res.json();
  const rows=(json.rows||[]).map(r=>({title:r.title,sku:r.sku,author:r.author,category:r.category,price:r.effective,stock:r.stock,status:t(CAT_STATUS_LABELS[r.status]||r.status),availability:t(CAT_AVAIL_LABELS[r.availability]||r.availability)}));
  whenAnalytics(NS=>{
   NS.exportCsv("catalogue-"+new Date().toISOString().slice(0,10)+".csv",[
    {key:"title",label:t("catColTitle")},{key:"sku",label:t("catColSku")},{key:"author",label:t("catColAuthor")},{key:"category",label:t("catColCategory")},{key:"price",label:t("catColPrice")},{key:"stock",label:t("catColStock")},{key:"status",label:t("catColStatus")},{key:"availability",label:t("catAvailability")}
   ],rows);
   toast(t("catExported"),1);
  });
 }catch(err){toast(t("catError"))}
}
function catReset(){
 C.filters={q:"",category:"all",status:"all",stock:"all",sort:"updated",dir:"desc",page:1,per:12};
 syncCatControls();loadCatalogue();
}

/* ===================== Generic admin resources ===================== */
Object.assign(T.en,{resSub:"Create, update and remove records in this module.",resSearch:"Search",resSearchPh:"Search records…",resRows:"Rows",resNew:"New record",resEdit:"Edit",resDelete:"Delete",resActions:"Actions",resSave:"Save",resConfirm:"Delete this record? This cannot be undone.",resCreated:"Record created",resUpdated:"Record updated",resDeleted:"Record deleted",resYes:"Yes",resNo:"No",resRoles:"roles",resForbidden:"You do not have permission to view this module.",resError:"Could not load records.",resRetry:"Retry",resNone:"— None —",resInUse:"This record cannot be deleted because other records still depend on it.",resFilters:"Filters",resFiltersTitle:"Advanced filters",resApplyFilters:"Apply filters",resResetFilters:"Reset filters",resClearFilters:"Clear all",resFilterAll:"All",resFilterAny:"Any",resFilterYes:"Yes",resFilterNo:"No",resFilterFrom:"from",resFilterTo:"to",resFilterMin:"Min",resFilterMax:"Max"});
Object.assign(T.sw,{resSub:"Unda, hariri na futa rekodi katika sehemu hii.",resSearch:"Tafuta",resSearchPh:"Tafuta rekodi…",resRows:"Safu",resNew:"Rekodi mpya",resEdit:"Hariri",resDelete:"Futa",resActions:"Vitendo",resSave:"Hifadhi",resConfirm:"Futa rekodi hii? Haiwezi kurejeshwa.",resCreated:"Rekodi imeundwa",resUpdated:"Rekodi imesasishwa",resDeleted:"Rekodi imefutwa",resYes:"Ndiyo",resNo:"Hapana",resRoles:"ruhusa",resForbidden:"Hauna ruhusa ya kuona sehemu hii.",resError:"Imeshindwa kupakia rekodi.",resRetry:"Jaribu tena",resNone:"— Hakuna —",resInUse:"Rekodi hii haiwezi kufutwa kwa sababu rekodi nyingine bado zinategemea.",resFilters:"Vichujio",resFiltersTitle:"Vichujio vya kina",resApplyFilters:"Tumia vichujio",resResetFilters:"Wezesha upya",resClearFilters:"Ondoa zote",resFilterAll:"Zote",resFilterAny:"Yoyote",resFilterYes:"Ndiyo",resFilterNo:"Hapana",resFilterFrom:"kuanzia",resFilterTo:"hadi",resFilterMin:"Kima cha chini",resFilterMax:"Kima cha juu"});

const RES=D.resources||{};
const RES_BASE=D.resourceBase||"/admin/resources";
const RES_SIZES=[10,25,50,100];
const RES_EDIT_ICON='<svg class="i" viewBox="0 0 24 24"><path d="M4 20h4l10-10-4-4L4 16zM14 6l4 4"/></svg>';
const RES_DEL_ICON='<svg class="i" viewBox="0 0 24 24"><path d="M4 7h16M9 7V5h6v2M7 7l1 13h8l1-13M10 11v6M14 11v6"/></svg>';
const R={module:null,key:null,data:null,loading:false,error:false,forbidden:false,page:1,q:"",per:25,sort:"",dir:"",filters:{},showFilters:false,timer:null,editing:null,formKey:null,saving:false,token:0,searchFocus:false};

function resModules(v){return RES[v]||[]}
function resHasModules(v){return resModules(v).length>0}
function resActive(v){
 const list=resModules(v);if(!list.length)return null;
 if(R.module===v&&R.key&&list.some(r=>r.key===R.key))return R.key;
 return list[0].key;
}
function resMetaLabel(v,key){const r=resModules(v).find(x=>x.key===key);return r?r.label:t(v)}
function moduleView(v){return resHasModules(v)?resourceView(v):listView(v)}
function resourceView(v){
 const list=resModules(v);
 if(!list.length)return listView(v);
 const key=resActive(v);
 const tabs=list.length>1?'<div class="res-tabs">'+list.map(r=>'<button type="button" class="res-tab" data-res-tab="'+r.key+'" aria-pressed="'+(r.key===key)+'">'+esc(r.label)+'</button>').join("")+'</div>':"";
 if(v==="catalogue"&&key==="books")return tabs+catView();
 return tabs+resBody(v,key);
}
function switchResource(v,key){
 clearTimeout(R.timer);R.searchFocus=false;
 R.token++;R.loading=false;
 R.module=v;R.key=key;R.data=null;R.error=false;R.forbidden=false;R.page=1;R.q="";R.sort="";R.dir="";R.filters={};R.showFilters=false;
 const q=document.getElementById("q");if(q)q.value="";
 render();scrollTo(0,0);
}
function resCurrent(v,key){return R.module===v&&R.key===key}
function resReady(v,key){return !!(R.data&&resCurrent(v,key))}
function maybeLoadResource(){
 const v=S.view;if(!resHasModules(v))return;
 const key=resActive(v);if(!key)return;
 if(v==="catalogue"&&key==="books")return;
 if(R.loading)return;
 if(resCurrent(v,key)&&(R.data||R.error||R.forbidden))return;
 loadResource(key,true);
}
function debounceResource(){clearTimeout(R.timer);R.timer=setTimeout(()=>{if(R.key)loadResource(R.key,false)},420)}
async function loadResource(key,reset){
 const v=S.view;
 const token=++R.token;
 R.module=v;R.key=key;R.loading=true;
 if(reset){R.data=null;R.error=false;R.forbidden=false;R.page=1;render()}
 const p=new URLSearchParams({page:String(R.page),per:String(R.per)});
 if(R.q)p.set("q",R.q);
 if(R.sort){p.set("sort",R.sort);p.set("dir",R.dir||"asc")}
 try{
  const res=await fetch(RES_BASE+"/"+key+"?"+p.toString(),{headers:{Accept:"application/json","X-Requested-With":"XMLHttpRequest"}});
  if(token!==R.token)return;
  if(res.status===403){R.forbidden=true;R.error=false;R.data=null}
  else if(!res.ok){throw new Error("HTTP "+res.status)}
  else {const data=await res.json();if(token!==R.token)return;R.data=data;R.error=false;R.forbidden=false}
 }catch(err){if(token!==R.token)return;R.error=true}
 if(token!==R.token)return;
 R.loading=false;render();
}
function resBody(v,key){
 const label=resMetaLabel(v,key);
 const current=resCurrent(v,key);
 if(R.forbidden&&current)return '<div class="head"><div><h1>'+esc(label)+'</h1></div></div><div class="card an-state"><b>'+t("resForbidden")+'</b></div>';
 const head='<div class="head"><div><h1>'+esc(label)+'</h1><p class="sub">'+t("resSub")+'</p></div></div>';
 if(R.error&&current)return head+'<div class="card an-state"><b>'+t("resError")+'</b><p style="margin-top:12px"><button class="pill solid" id="res-retry">'+t("resRetry")+'</button></p></div>';
 if(!resReady(v,key))return head+'<div class="card"><div class="an-skel" style="height:280px"></div></div>';
 return head+resToolbar()+resTable();
}
function resToolbar(){
 const can=(R.data&&R.data.can)||{};
 return '<div class="an-toolbar res-toolbar">'
  +'<label class="an-field" style="flex:1;min-width:220px"><span>'+t("resSearch")+'</span><input class="an-input" id="res-q" type="search" value="'+esc(R.q)+'" placeholder="'+t("resSearchPh")+'"></label>'
  +'<label class="an-field"><span>'+t("resRows")+'</span><select class="an-select" id="res-per">'+RES_SIZES.map(n=>'<option value="'+n+'"'+(n===R.per?" selected":"")+'>'+n+'</option>').join("")+'</select></label>'
  +'<span class="an-grow"></span>'
  +'<div class="an-actions"><button class="pill" id="res-refresh" type="button">'+t("refresh")+'</button>'+(can.create?'<button class="pill solid" id="res-new" type="button">'+t("resNew")+'</button>':"")+'</div>'
  +'</div>';
}
function resCell(r,k,f){
 const v=r.values?r.values[k]:r[k];
 if(f.type==="belongsTo"){
  const lbl=r.labels&&r.labels[k]!=null?r.labels[k]:v;
  return lbl==null||lbl===""?'<span class="res-muted">'+t("resNone")+'</span>':esc(lbl);
 }
 if(v==null||v==="")return '<span class="res-muted">—</span>';
 switch(f.type){
  case "boolean":return v?'<span class="badge ok">'+t("resYes")+'</span>':'<span class="badge">'+t("resNo")+'</span>';
  case "money":return esc(tzs(Number(v)));
  case "decimal":return esc(String(v));
  case "date":return esc(String(v).slice(0,10));
  case "datetime":return esc(String(v).replace("T"," ").slice(0,16));
  case "select":{const o=(f.options||[]).find(x=>String(x.value)===String(v));return '<span class="badge">'+esc(o?o.label:v)+'</span>'}
  case "json":return '<span class="res-muted">'+esc(JSON.stringify(v).slice(0,48))+'</span>';
  case "roles":case "belongsToMany":return '<span class="badge">'+((v&&v.length)||0)+'</span>';
  default:return esc(v);
 }
}
function resTable(){
 const schema=R.data.resource,meta=R.data.meta,rows=R.data.rows,can=R.data.can||{};
 const fields={};schema.fields.forEach(f=>{fields[f.key]=f});
 const cols=schema.columns;
 const sortable=schema.sort||[];
 const head=cols.map(k=>{const f=fields[k]||{label:k};const dir=R.sort===k?R.dir:"";const attrs=sortable.indexOf(k)>=0?' class="an-sort" data-res-sort="'+esc(k)+'"':'';return '<th'+attrs+'>'+esc(f.label)+(dir?(dir==="asc"?" ▲":" ▼"):"")+'</th>'}).join("")+'<th style="text-align:right">'+t("resActions")+'</th>';
 const body=rows.length?rows.map(r=>{
  const cells=cols.map(k=>'<td>'+resCell(r,k,fields[k]||{type:"text"})+'</td>').join("");
  const acts=(can.update?'<button type="button" class="row-act" data-res-edit="'+r.id+'" title="'+t("resEdit")+'">'+RES_EDIT_ICON+'</button>':'')+(can.delete?'<button type="button" class="row-act danger" data-res-del="'+r.id+'" title="'+t("resDelete")+'">'+RES_DEL_ICON+'</button>':'');
  return '<tr>'+cells+'<td><div class="cat-actions">'+acts+'</div></td></tr>';
 }).join(""):'<tr><td colspan="'+(cols.length+1)+'" class="flat">'+t("none")+'</td></tr>';
 const start=meta.total?((meta.page-1)*meta.per+1):0,end=Math.min(meta.page*meta.per,meta.total),last=meta.lastPage||1;
 return '<div class="card"><div class="tw"><table><thead><tr>'+head+'</tr></thead><tbody>'+body+'</tbody></table></div>'
  +'<div class="an-pager"><span>'+t("anShowing")+' '+start+'–'+end+' '+t("anOf")+' '+meta.total+' '+t("anRows")+'</span><button type="button" data-res-page="prev" '+(meta.page<=1?"disabled":"")+'>‹</button><span>'+meta.page+' / '+last+'</span><button type="button" data-res-page="next" '+(meta.page>=last?"disabled":"")+'>›</button></div></div>';
}
function resField(f,record){
 const id="rf-"+f.key;
 const val=record&&record.values?record.values[f.key]:(f.type==="boolean"?0:"");
 const must=(!record&&f.requiredOnCreate)||f.required;
 const req=must?" required":"";
 const star=must?" *":"";
 if(f.type==="boolean")return '<label class="check"><input type="checkbox" id="'+id+'" data-rf="'+esc(f.key)+'" '+(val?'checked':'')+'><span>'+esc(f.label)+'</span></label>';
 if(f.type==="select"){const opts=(f.options||[]).map(o=>'<option value="'+esc(o.value)+'"'+(String(o.value)===String(val)?" selected":"")+'>'+esc(o.label)+'</option>').join("");return '<div class="field"><label for="'+id+'">'+esc(f.label)+star+'</label><select id="'+id+'" data-rf="'+esc(f.key)+'"'+req+'>'+opts+'</select></div>'}
 if(f.type==="belongsTo"){const opts='<option value="">'+t("resNone")+'</option>'+(f.options||[]).map(o=>'<option value="'+esc(o.value)+'"'+(String(o.value)===String(val)?" selected":"")+'>'+esc(o.label)+'</option>').join("");return '<div class="field"><label for="'+id+'">'+esc(f.label)+star+'</label><select id="'+id+'" data-rf="'+esc(f.key)+'"'+req+'>'+opts+'</select></div>'}
 if(f.type==="belongsToMany"||f.type==="roles"){const sel=(val||[]).map(String);const opts=(f.options||[]).map(o=>'<option value="'+esc(o.value)+'"'+(sel.indexOf(String(o.value))>=0?" selected":"")+'>'+esc(o.label)+'</option>').join("");return '<div class="field"><label for="'+id+'">'+esc(f.label)+'</label><select id="'+id+'" data-rf="'+esc(f.key)+'" multiple size="5">'+opts+'</select></div>'}
 if(f.type==="textarea"||f.type==="json"){const text=f.type==="json"&&val!=null&&val!==""?(typeof val==="string"?val:JSON.stringify(val,null,2)):"";return '<div class="field"><label for="'+id+'">'+esc(f.label)+star+'</label><textarea id="'+id+'" data-rf="'+esc(f.key)+'" rows="'+(f.type==="json"?5:3)+'"'+req+'>'+esc(text)+'</textarea></div>'}
 if(f.type==="password")return '<div class="field"><label for="'+id+'">'+esc(f.label)+star+'</label><input id="'+id+'" data-rf="'+esc(f.key)+'" type="password" autocomplete="new-password"'+req+' placeholder="'+(record?"Leave blank to keep current":"")+'"></div>';
 const type=f.type==="email"?"email":f.type==="url"?"url":f.type==="date"?"date":f.type==="datetime"?"datetime-local":(f.type==="number"||f.type==="money"||f.type==="decimal")?"number":"text";
 const step=f.type==="money"?' step="0.01"':f.type==="decimal"?' step="0.001"':"";
 return '<div class="field"><label for="'+id+'">'+esc(f.label)+star+'</label><input id="'+id+'" data-rf="'+esc(f.key)+'" type="'+type+'" value="'+esc(val==null?"":val)+'"'+step+req+'></div>';
}
function openResourceForm(record){
 if(!resReady(S.view,resActive(S.view)))return;
 document.querySelectorAll("[data-res-overlay]").forEach(m=>m.remove());
 R.editing=record||null;R.formKey=R.key;
 const schema=R.data.resource;
 const title=(record?t("resEdit"):t("resNew"))+" · "+schema.singular;
 const fields=schema.fields.map(f=>resField(f,record)).join("");
 const html='<div class="overlay center open" data-res-overlay aria-hidden="false"><div class="modal-scrim" data-res-close></div><div class="modal" data-size="lg" role="dialog" aria-modal="true"><div class="modal-head"><h2>'+esc(title)+'</h2><button type="button" class="icon-btn" data-res-close aria-label="'+t("mClose")+'">✕</button></div><form class="modal-form" data-res-form novalidate>'+fields+'<p class="modal-note cat-error" data-res-error hidden></p><div class="modal-foot"><button type="button" class="pill" data-res-close>'+t("mCancel")+'</button><button type="submit" class="pill solid">'+t("resSave")+'</button></div></form></div></div>';
 const host=document.createElement("div");host.innerHTML=html;const overlay=host.firstElementChild;document.body.appendChild(overlay);document.body.style.overflow="hidden";
 const first=overlay.querySelector("input,select,textarea");if(first)first.focus();
}
function closeResourceModal(){document.querySelectorAll("[data-res-overlay]").forEach(m=>m.remove());document.body.style.overflow=""}
function resFormError(f,msg){const el=f.querySelector("[data-res-error]");if(el){el.textContent=msg;el.hidden=false}}
function resFind(id){const rows=(R.data&&R.data.rows)||[];return rows.find(r=>String(r.id)===String(id))||null}
async function submitResource(f){
 if(R.saving||!R.data)return;
 const key=R.formKey,record=R.editing,schema=R.data.resource;
 const payload={};
 schema.fields.forEach(field=>{
  const el=f.querySelector('[data-rf="'+field.key+'"]');if(!el)return;
  if(field.type==="boolean"){payload[field.key]=el.checked?1:0;return}
  if(field.type==="belongsToMany"||field.type==="roles"){payload[field.key]=[...el.selectedOptions].map(o=>Number(o.value));return}
  const v=el.value;
  if(field.type==="password"&&v==="")return;
  if(v===""){if(field.nullable)payload[field.key]=null;return}
  payload[field.key]=v;
 });
 const btn=f.querySelector("[type=submit]");if(btn)btn.disabled=true;R.saving=true;
 const url=RES_BASE+"/"+key+(record?"/"+record.id:"");
 try{
  const res=await fetch(url,{method:record?"PUT":"POST",headers:{Accept:"application/json","Content-Type":"application/json","X-Requested-With":"XMLHttpRequest","X-CSRF-TOKEN":CAT_CSRF()},body:JSON.stringify(payload)});
  if(res.status===422){const j=await res.json();const e=j&&j.errors?Object.values(j.errors)[0]:null;resFormError(f,e&&e[0]?e[0]:(j&&j.message?j.message:t("catInvalid")));return}
  if(res.status===403){resFormError(f,t("catForbidden"));return}
  if(!res.ok)throw new Error("HTTP "+res.status);
  closeResourceModal();R.editing=null;
  toast(t(record?"resUpdated":"resCreated"),1);
  R.data=null;await loadResource(key,true);
 }catch(err){resFormError(f,t("catError"))}
 finally{R.saving=false;if(btn)btn.disabled=false}
}
async function deleteResource(id){
 const key=R.key;if(!key)return;
 if(!window.confirm(t("resConfirm")))return;
 try{
  const res=await fetch(RES_BASE+"/"+key+"/"+id,{method:"DELETE",headers:{Accept:"application/json","X-Requested-With":"XMLHttpRequest","X-CSRF-TOKEN":CAT_CSRF()}});
  if(res.status===403){toast(t("catForbidden"));return}
  if(res.status===409){toast(t("resInUse"));return}
  if(!res.ok)throw new Error("HTTP "+res.status);
  toast(t("resDeleted"),1);R.data=null;await loadResource(key,true);
 }catch(err){toast(t("catError"))}
}
function sortResource(k){if(R.sort===k)R.dir=R.dir==="asc"?"desc":"asc";else{R.sort=k;R.dir="asc"}R.page=1;if(R.key)loadResource(R.key,false)}
function pageResource(d){const meta=R.data&&R.data.meta;if(!meta)return;const p=R.page+(d==="next"?1:-1);if(p<1||p>meta.lastPage)return;R.page=p;loadResource(R.key,false)}

function render(){
 document.documentElement.lang=S.lang;
 $("#nav").innerHTML=`<div class="nav-group">${navLink("dashboard")}</div>`+NAV_GROUPS.map(g=>{const closed=navClosed.has(g[0]);return `<div class="nav-group${closed?" closed":""}" data-nav-group="${g[0]}"><button type="button" class="nav-title" aria-expanded="${closed?"false":"true"}">${t(g[0])}<svg class="i caret" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></svg></button><div class="nav-sub">${g[1].map(navLink).join("")}</div></div>`}).join("");
 $("#view").innerHTML=S.view==="dashboard"?dashboardView():moduleView(S.view);
 $("#q").placeholder=t("search");
 if(R.searchFocus){const s=document.getElementById("res-q");if(s){s.focus();const n=s.value.length;try{s.setSelectionRange(n,n)}catch(err){}}R.searchFocus=false}
 $$("[data-lang]").forEach(b=>b.setAttribute("aria-pressed",b.dataset.lang===S.lang));
 translateDom();
 renderNotifications();
 document.title="Nakala Supply – "+t(S.view);
 if(S.view==="dashboard")mountAnalytics();
 else{
  if(window.NSAnalytics)window.NSAnalytics.destroyAll();
  if(S.view==="catalogue"&&resActive("catalogue")==="books")maybeLoadCatalogue();
  maybeLoadResource();
 }
}
function translateDom(){$$("[data-i18n]").forEach(e=>e.textContent=t(e.dataset.i18n));$$("[data-i18n-ph]").forEach(e=>e.placeholder=t(e.dataset.i18nPh));$$("[data-i18n-aria]").forEach(e=>e.setAttribute("aria-label",t(e.dataset.i18nAria)))}
let notifCleared=false;
function renderNotifications(){
 const list=$("#notifList");if(!list)return;
 const bell=$("#bell");
 if(notifCleared){list.innerHTML='<li class="menu-empty">'+t("notifEmpty")+'</li>';if(bell)bell.classList.remove("has");return}
 const items=[];
 (D.approvals||[]).forEach(a=>items.push({tab:"orders",ic:ICON.finance,t:t("notifApproval"),s:a[0]+" · "+a[1]+" · "+tzs(a[2])}));
 if((D.lowStock||{}).count)items.push({tab:"inventory",ic:ICON.inventory,t:t("notifLow").replace("{n}",nf(D.lowStock.count)),s:t("notifLowSub")});
 (D.orders||[]).slice(0,4).forEach(o=>items.push({tab:"orders",ic:ICON.orders,t:t("notifOrder")+" "+o[0],s:o[1]+" · "+tzs(o[3])}));
 if(!items.length){list.innerHTML='<li class="menu-empty">'+t("notifEmpty")+'</li>';if(bell)bell.classList.remove("has");return}
 if(bell)bell.classList.add("has");
 list.innerHTML=items.slice(0,8).map(i=>'<li><button class="notif-item" data-go="'+i.tab+'"><span class="dot">'+ico(i.ic)+'</span><span class="txt"><b>'+i.t+'</b><span>'+i.s+'</span></span></button></li>').join("");
}
function closeMenus(){$$(".menu").forEach(m=>m.hidden=true);$$("[aria-haspopup]").forEach(b=>b.setAttribute("aria-expanded","false"))}
function toggleMenu(id,btn){const m=document.getElementById(id);if(!m)return;const willOpen=m.hidden;closeMenus();if(willOpen){m.hidden=false;btn.setAttribute("aria-expanded","true")}}
function openModal(id){const m=document.getElementById(id);if(!m)return;closeMenus();m.classList.add("open");m.setAttribute("aria-hidden","false");document.body.style.overflow="hidden"}
function closeModal(m){if(!m)return;m.classList.remove("open");m.setAttribute("aria-hidden","true");if(!document.querySelector(".overlay.open"))document.body.style.overflow=""}
function toast(m,ok){const e=document.createElement("div");e.className="toast"+(ok?" ok":"");e.textContent=m;$("#toasts").append(e);setTimeout(()=>e.remove(),4000)}
function go(v){if(!URLS[v])return;clearTimeout(R.timer);R.searchFocus=false;S.view=v;S.q="";R.token++;R.loading=false;R.module=v;R.key=null;R.data=null;R.error=false;R.forbidden=false;R.page=1;R.q="";R.sort="";R.dir="";R.filters={};R.showFilters=false;NAV_GROUPS.forEach(g=>{if(g[1].includes(v))navClosed.delete(g[0])});$("#q").value="";$("#app").classList.remove("open");closeMenus();history.pushState({view:v},"",URLS[v]);render();scrollTo(0,0)}
document.addEventListener("click",e=>{
 const g=e.target.closest("[data-go]");
 if(g){if(g.tagName==="A"&&(e.metaKey||e.ctrlKey||e.shiftKey||e.button!==0))return;e.preventDefault();go(g.dataset.go);return}
 const b=e.target.closest("button");if(!b)return;
 if(b.classList.contains("nav-title")){const grp=b.closest(".nav-group");const closed=grp.classList.toggle("closed");b.setAttribute("aria-expanded",String(!closed));if(grp.dataset.navGroup){closed?navClosed.add(grp.dataset.navGroup):navClosed.delete(grp.dataset.navGroup)}}
 else if(b.dataset.anChart){A.chart=b.dataset.anChart;render()}
 else if(b.dataset.anCompare!==undefined){A.compare=b.dataset.anCompare==="1";loadAnalytics()}
 else if(b.dataset.anPage){A.table.page+=(b.dataset.anPage==="next"?1:-1);renderTableParts()}
 else if(b.id==="an-reset"){A.range="30d";A.status="all";A.category="all";A.compare=true;A.chart="area";A.table={sort:"revenue",dir:"desc",page:1,per:10,q:""};loadAnalytics()}
 else if(b.id==="an-refresh")loadAnalytics(true);
 else if(b.id==="an-export")anExportCsv();
 else if(b.id==="an-retry")loadAnalytics();
 else if(b.dataset.range){S.range=+b.dataset.range;render()}
 else if(b.dataset.chart){S.chart=b.dataset.chart;render()}
 else if(b.dataset.lang){S.lang=b.dataset.lang;save("ns-lang",S.lang);render();toast(t("langSet"),1)}
 else if(b.dataset.modal)openModal(b.dataset.modal);
 else if(b.id==="refresh"){const d=$("#dash");if(d)d.classList.add("skel");b.classList.add("spin");setTimeout(()=>location.reload(),600)}
 else if(b.id==="theme"){S.theme=S.theme==="dark"?"light":"dark";document.documentElement.dataset.theme=S.theme;save("ns-theme",S.theme);toast(t("themeSet"));if(S.view==="dashboard")render()}
 else if(b.id==="menu"){innerWidth<=820?$("#app").classList.toggle("open"):$("#app").classList.toggle("collapsed")}
 else if(b.id==="bell")toggleMenu("notifMenu",b);
 else if(b.id==="profileBtn")toggleMenu("profileMenu",b);
 else if(b.id==="notifClear"){notifCleared=true;renderNotifications();toast(t("notifCleared"),1);}
});
document.addEventListener("click",e=>{
 if(!e.target.closest(".menu")&&!e.target.closest("#bell")&&!e.target.closest("#profileBtn"))closeMenus();
});
document.addEventListener("click",e=>{
 const c=e.target.closest("[data-modal-close]");if(c)closeModal(c.closest(".overlay"));
});
document.addEventListener("keydown",e=>{if(e.key==="Escape"){const m=document.querySelector(".overlay.open");if(m)closeModal(m);else closeMenus()}});
document.addEventListener("submit",e=>{const f=e.target.closest("[data-modal-form]");if(!f)return;e.preventDefault();closeModal(f.closest(".overlay"));f.reset();toast(t("mSubmitted"),1)});
document.addEventListener("click",e=>{
 const th=e.target.closest("th.an-sort[data-an-sort]");if(!th)return;
 const k=th.dataset.anSort;
 if(A.table.sort===k)A.table.dir=A.table.dir==="asc"?"desc":"asc";else{A.table.sort=k;A.table.dir="desc"}
 A.table.page=1;renderTableParts();
});
document.addEventListener("click",e=>{
 const th=e.target.closest("th.an-sort[data-cat-sort]");
 if(th){const k=th.dataset.catSort;if(C.filters.sort===k)C.filters.dir=C.filters.dir==="asc"?"desc":"asc";else{C.filters.sort=k;C.filters.dir="asc"}C.filters.page=1;loadCatalogue();return}
 const pg=e.target.closest("[data-cat-page]");if(pg){C.filters.page+=(pg.dataset.catPage==="next"?1:-1);loadCatalogue();return}
 const b=e.target.closest("button");if(!b)return;
 if(b.id==="cat-add")openCatalogueForm(null);
 else if(b.dataset.catEdit)openCatalogueForm(catFind(b.dataset.catEdit));
 else if(b.dataset.catDel){const bk=catFind(b.dataset.catDel);if(bk)confirmCatalogueDelete(bk)}
 else if(b.id==="cat-reset")catReset();
 else if(b.id==="cat-export")catExport();
 else if(b.id==="cat-refresh")loadCatalogue(true);
 else if(b.id==="cat-retry")loadCatalogue();
 else if(b.id==="m-confirm-ok"){const bk=C.pendingDelete;C.pendingDelete=null;closeModal(b.closest(".overlay"));if(bk)deleteCatalogue(bk)}
});
document.addEventListener("change",e=>{
 const el=e.target;
 if(el.id==="an-range"){A.range=el.value;if(A.range!=="custom"){A.from="";A.to=""}loadAnalytics()}
 else if(el.id==="an-status"){A.status=el.value;A.table.page=1;loadAnalytics()}
 else if(el.id==="an-category"){A.category=el.value;A.table.page=1;loadAnalytics()}
 else if(el.id==="an-from"){A.from=el.value;debounceAnalytics()}
 else if(el.id==="an-to"){A.to=el.value;debounceAnalytics()}
 else if(el.id==="cat-category"){C.filters.category=el.value;C.filters.page=1;loadCatalogue()}
 else if(el.id==="cat-status"){C.filters.status=el.value;C.filters.page=1;loadCatalogue()}
 else if(el.id==="cat-stock"){C.filters.stock=el.value;C.filters.page=1;loadCatalogue()}
 else if(el.id==="cat-per"){C.filters.per=Number(el.value)||12;C.filters.page=1;loadCatalogue()}
 else if(el.dataset&&el.dataset.imgFile){catImgFromFile(el.dataset.imgFile)}
});
document.addEventListener("input",e=>{if(e.target.id==="an-search"){A.table.q=e.target.value;A.table.page=1;renderTableParts()}
 else if(e.target.id==="cat-q"){C.filters.q=e.target.value;C.filters.page=1;debounceCatalogue()}
 else if(e.target.dataset&&e.target.dataset.imgUrl){catImgPreview(e.target.dataset.imgUrl,e.target.value.trim())}});
document.addEventListener("submit",e=>{const f=e.target.closest("[data-catalogue-form]");if(!f)return;e.preventDefault();submitCatalogue(f)});
document.addEventListener("click",e=>{
 const tab=e.target.closest("[data-res-tab]");
 if(tab){e.preventDefault();switchResource(S.view,tab.dataset.resTab);return}
 const closer=e.target.closest("[data-res-close]");
 if(closer){e.preventDefault();closeResourceModal();return}
 const th=e.target.closest("[data-res-sort]");
 if(th){e.preventDefault();if(R.data)sortResource(th.dataset.resSort);return}
 const pg=e.target.closest("[data-res-page]");
 if(pg){e.preventDefault();if(R.data)pageResource(pg.dataset.resPage);return}
 const b=e.target.closest("button");if(!b)return;
 if(b.id==="res-new"){e.preventDefault();openResourceForm(null)}
 else if(b.id==="res-refresh"){e.preventDefault();if(R.key)loadResource(R.key,false)}
 else if(b.id==="res-retry"){e.preventDefault();if(R.key)loadResource(R.key,true)}
 else if(b.dataset.resEdit){e.preventDefault();openResourceForm(resFind(b.dataset.resEdit))}
 else if(b.dataset.resDel){e.preventDefault();deleteResource(b.dataset.resDel)}
});
document.addEventListener("input",e=>{if(e.target.id==="res-q"){R.q=e.target.value;R.page=1;R.searchFocus=true;debounceResource()}});
document.addEventListener("change",e=>{if(e.target.id==="res-per"){R.per=Number(e.target.value)||25;R.page=1;if(R.key)loadResource(R.key,false)}});
document.addEventListener("submit",e=>{const f=e.target.closest("[data-res-form]");if(!f)return;e.preventDefault();submitResource(f)});
$("#scrim").onclick=()=>$("#app").classList.remove("open");
$("#q").addEventListener("input",e=>{
 if(resHasModules(S.view)&&!(S.view==="catalogue"&&resActive("catalogue")==="books")){R.q=e.target.value;R.page=1;debounceResource();return}
 S.q=e.target.value;if(S.view==="dashboard")return;render();$("#q").focus();
});
const savedLang=load("ns-lang");S.lang=savedLang||((navigator.language||"").startsWith("sw")?"sw":"en");
S.theme=load("ns-theme")||(matchMedia("(prefers-color-scheme:dark)").matches?"dark":"light");
document.documentElement.dataset.theme=S.theme;
const PATH2VIEW={};Object.keys(URLS).forEach(k=>{try{PATH2VIEW[new URL(URLS[k],location.origin).pathname]=k}catch(e){}});
window.addEventListener("popstate",e=>{const v=(e.state&&e.state.view)||PATH2VIEW[location.pathname]||"dashboard";if(v!==S.view){S.view=v;S.q="";R.token++;R.loading=false;R.module=v;R.key=null;R.data=null;R.error=false;R.forbidden=false;R.page=1;R.q="";R.sort="";R.dir="";R.filters={};R.showFilters=false;$("#q").value="";render();scrollTo(0,0)}});
render();
</script>
@endpush
