(() => {
  'use strict';
  const routes = window.ocaCheckoutRoutes;
  if (!routes) return;
  const labels = {
    pl: ['Wysyłka','Płatność','Dane kontaktowe','Adres dostawy','Dane rozliczeniowe','Edytuj','Uzupełnij dane','Gotowe','Przejdź do płatności','Wróć do wysyłki','Etapy zamówienia','Zamknij','Szukaj kraju'],
    en: ['Shipping','Payment','Contact details','Delivery address','Billing details','Edit','Add details','Done','Continue to payment','Back to shipping','Checkout steps','Close','Search countries'],
    de: ['Versand','Zahlung','Kontaktdaten','Lieferadresse','Rechnungsdaten','Bearbeiten','Daten ergänzen','Fertig','Weiter zur Zahlung','Zurück zum Versand','Bestellschritte','Schließen','Land suchen'],
    fr: ['Livraison','Paiement','Coordonnées','Adresse de livraison','Facturation','Modifier','Ajouter les coordonnées','Terminé','Passer au paiement','Retour à la livraison','Étapes de commande','Fermer','Rechercher un pays'],
    es: ['Envío','Pago','Datos de contacto','Dirección de envío','Facturación','Editar','Añadir datos','Listo','Continuar al pago','Volver al envío','Pasos del pedido','Cerrar','Buscar país'],
    cs: ['Doprava','Platba','Kontaktní údaje','Doručovací adresa','Fakturační údaje','Upravit','Doplnit údaje','Hotovo','Pokračovat k platbě','Zpět na dopravu','Kroky objednávky','Zavřít','Vyhledat zemi'],
    ro: ['Livrare','Plată','Date de contact','Adresă de livrare','Date de facturare','Editează','Adaugă date','Gata','Continuă la plată','Înapoi la livrare','Etapele comenzii','Închide','Caută țara'],
    uk: ['Доставка','Оплата','Контактні дані','Адреса доставки','Платіжні дані','Редагувати','Додати дані','Готово','Перейти до оплати','Повернутися до доставки','Етапи замовлення','Закрити','Знайти країну']
  };
  const t = labels[(window.ocaCommunityCheckoutLanguage || window.OCAEU?.language || document.documentElement.lang || 'pl').slice(0,2)] || labels.en;
  const ids = ['contact-fields','shipping-fields','billing-fields'];
  const cards = new Map();
  let active, drawer, form, root, nav, next, scheduled = false;
  function element(tag, cls, value) {
    const node = document.createElement(tag);
    if (cls) node.className = cls;
    if (value) node.textContent = value;
    return node;
  }
  function button(cls, value) {
    const node = element('button', cls, value);
    node.type = 'button';
    return node;
  }
  function urlFor(step) {
    const url = new URL(routes[step]);
    for (const [k,v] of new URLSearchParams(location.search)) {
      if (['lang','oca_lang','oca-language'].includes(k)) url.searchParams.set(k,v);
    }
    return url;
  }
  function currentStep() {
    const norm = s => s.replace(/\/+$/, '');
    return new URLSearchParams(location.search).get('oca_step') === 'payment' ||
      (new URL(routes.payment).searchParams.get('oca_step') === null &&
       norm(location.pathname) === norm(new URL(routes.payment).pathname)) ? 'payment' : 'shipping';
  }
  const visible = node => !!node.getClientRects().length && getComputedStyle(node).visibility !== 'hidden';
  function summary(block) {
    const nativeCard = block.querySelector('.wc-block-components-address-card address');
    if (nativeCard && nativeCard.textContent.trim()) return [...nativeCard.children].map(node => node.textContent.trim()).filter(Boolean).join('\n');
    const prefix = block.id === ids[1] ? 'shipping-' : 'billing-';
    const value = id => block.querySelector('#' + id)?.value.trim() || '';
    if (block.id === ids[0]) return [value('email'),block.querySelector('[autocomplete="tel"]')?.value].filter(Boolean).join('\n');
    const country = block.querySelector('select[id$="-country"]');
    return [['first_name','last_name'],['address_1','address_2'],['postcode','city']]
      .map(row => row.map(k => value(prefix + k)).filter(Boolean).join(' ')).filter(Boolean)
      .concat(country?.value ? [country.selectedOptions[0]?.textContent] : []).join('\n');
  }
  function updateCard(entry) {
    const value = summary(entry.block);
    if (entry.text.textContent !== value) entry.text.textContent = value;
    const caption = value ? t[5] : t[6];
    if (entry.edit.textContent !== caption) entry.edit.textContent = caption;
  }
  function closeDrawer(focus = true) {
    if (!drawer) return;
    const {block, edit, frame, controls, backdrop, restore, picker} = drawer;
    drawer = null;
    if (block.hasAttribute('popover')) { block.hidePopover(); block.removeAttribute('popover'); }
    block.classList.remove('oca-editing');
    for (const [key,val] of restore) {
      if (val === null) block.removeAttribute(key); else block.setAttribute(key,val);
    }
    controls.remove(); frame.remove(); backdrop.remove(); picker?.remove();
    document.documentElement.classList.remove('oca-drawer-open');
    if (focus && edit.isConnected) edit.focus({preventScroll:true});
  }
  function countrySearch(block) {
    const select = block.querySelector('select[id$="-country"]');
    if (!select || select.options.length < 12) return;
    const details = element('details','oca-country-search');
    const label = element('summary','',t[12]);
    const search = element('input');
    search.type = 'search'; search.autocomplete = 'off'; search.setAttribute('aria-label',t[12]);
    const results = element('div','oca-countries');
    const normalize = value => value.toLocaleLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'');
    function list() {
      results.replaceChildren();
      for (const opt of select.options) {
        if (!opt.value || !normalize(opt.text).includes(normalize(search.value.trim()))) continue;
        const pick = button('', opt.text);
        pick.onclick = () => {
          select.value = opt.value;
          select.dispatchEvent(new Event('change',{bubbles:true}));
          details.open = false;
          label.focus();
        };
        results.append(pick);
      }
    }
    details.addEventListener('toggle', () => { if (details.open) {list(); search.focus();} });
    search.oninput = list;
    details.append(label,search,results);
    const field = select.closest('.wc-block-components-country-input') || select.parentElement;
    field.before(details);
    return details;
  }
  function openDrawer(entry, target) {
    closeDrawer(false);
    const {block,edit} = entry;
    const title = t[2 + ids.indexOf(block.id)];
    const frame = element('div','oca-drawer-head'), heading = element('strong','',title);
    const close = button('oca-close','×'); close.setAttribute('aria-label',t[11]);
    const backdrop = element('div','oca-drawer-backdrop');
    const controls = element('div','oca-drawer-foot'), done = button('oca-gold',t[7]);
    frame.append(heading,close); controls.append(done);
    const restore = ['role','aria-modal','aria-label'].map(a=>[a,block.getAttribute(a)]);
    block.setAttribute('role','dialog'); block.setAttribute('aria-modal','true'); block.setAttribute('aria-label',title);
    block.prepend(frame); block.append(controls); block.classList.add('oca-editing');
    document.body.append(backdrop);
    if (typeof block.showPopover === 'function') { block.setAttribute('popover','manual'); block.showPopover(); }
    document.documentElement.classList.add('oca-drawer-open');
    const nativeEdit = block.querySelector('.wc-block-components-address-card__edit');
    if (nativeEdit && visible(nativeEdit)) nativeEdit.click();
    drawer = {block,edit,frame,controls,backdrop,restore,picker:countrySearch(block)};
    close.onclick = backdrop.onclick = () => closeDrawer();
    done.onclick = () => {
      const bad = invalidField(block);
      if (bad) { bad.focus(); bad.reportValidity(); return; }
      closeDrawer();
    };
    (target || close).focus({preventScroll:true});
  }
  function invalidField(block) {
    return [...block.querySelectorAll('input,select,textarea')].find(n => n.willValidate && n.validity && !n.validity.valid && n.type !== 'hidden' && !n.disabled && visible(n));
  }
  function syncCards() {
    for (const [id,entry] of cards) {
      if (entry.block.isConnected) {updateCard(entry);continue;}
      if (drawer?.block === entry.block) closeDrawer(false);
      entry.card.remove(); cards.delete(id);
    }
    for (const id of ids) {
      const block = form.querySelector('#'+id);
      if (!block || cards.has(id)) continue;
      const title = t[2+ids.indexOf(id)];
      const card = element('section','oca-data-card'), head = element('div','oca-card-head');
      const edit = button('oca-edit-link',t[5]), copy = element('p','oca-address-summary');
      edit.setAttribute('aria-label',t[5]+' · '+title);
      head.append(element('h3','',title),edit);card.append(head,copy);
      const entry = {block,card,edit,text:copy};
      edit.onclick = () => openDrawer(entry);
      block.before(card);block.classList.add('oca-native-editor');cards.set(id,entry);updateCard(entry);
    }
  }
  function apply(step, moveFocus) {
    closeDrawer(false); active = step;
    root.dataset.ocaStep = step;
    for (const link of nav.querySelectorAll('a')) {
      if (link.dataset.step === step) link.setAttribute('aria-current','step');
      else link.removeAttribute('aria-current');
    }
    next.hidden = step !== 'shipping';
    if (moveFocus) { nav.scrollIntoView({block:'start'}); nav.querySelector('[aria-current]').focus({preventScroll:true}); }
  }
  function change(step, validate = true) {
    if (step === 'payment' && validate && active === 'shipping') {
      for (const entry of cards.values()) {
        // Reveal the original controls before checking native conditional visibility.
        entry.block.classList.add('oca-check-valid');
        const bad = [...entry.block.querySelectorAll('input,select,textarea')].find(n => visible(n) && n.willValidate && !n.validity.valid);
        entry.block.classList.remove('oca-check-valid');
        if (bad) { openDrawer(entry,bad); bad.reportValidity(); return; }
      }
    }
    const url = urlFor(step);
    if (location.href !== url.href) history.pushState(history.state,'',url);
    apply(step,true);
  }
  function mount() {
    form = document.querySelector('.wc-block-checkout__form'); if (!form) return;
    root = form.closest('.wc-block-checkout'); if (!root || !form.querySelector('.wc-block-checkout__actions')) return;
    nav = element('nav','oca-step-nav');nav.setAttribute('aria-label',t[10]);
    for (const [i,step] of ['shipping','payment'].entries()) {
      const link = element('a'), badge = element('span','oca-step-number',String(i+1));
      badge.setAttribute('aria-hidden','true');link.href=urlFor(step);link.dataset.step=step;
      link.append(badge,element('span','',t[i]));
      link.onclick = event => { if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;event.preventDefault();change(step); };
      nav.append(link);
    }
    next=button('oca-gold oca-step-next',t[8]); next.dataset.ocaNext=''; next.onclick=()=>change('payment');
    root.before(nav); form.after(next);
    syncCards(); apply(currentStep(),false);
    form.addEventListener('input',schedule); form.addEventListener('change',schedule);
    form.addEventListener('keydown',event=>{
      if (active==='shipping' && event.key==='Enter' && event.target.matches('input:not([type="checkbox"]):not([type="radio"])')) event.preventDefault();
    });
    form.addEventListener('submit',event=>{if(active==='shipping'){event.preventDefault();event.stopImmediatePropagation();change('payment');}},true);
    form.addEventListener('invalid',event=>{
      const entry=[...cards.values()].find(e=>e.block.contains(event.target));
      if(entry && drawer?.block!==entry.block){if(active==='payment')change('shipping',false);openDrawer(entry,event.target);}
    },true);
    window.addEventListener('popstate',()=>apply(currentStep(),true));
    new MutationObserver(schedule).observe(form,{childList:true,subtree:true,attributes:true,attributeFilter:['aria-invalid']});
    return true;
  }
  function schedule() {
    if (scheduled) return; scheduled=true;
    requestAnimationFrame(()=>{
      scheduled=false;syncCards();
      if(active==='payment'){
        const bad=form.querySelector('.oca-native-editor [aria-invalid="true"]');
        if(bad){const entry=cards.get(bad.closest('.oca-native-editor').id);if(entry){change('shipping',false);openDrawer(entry,bad);}}
      }
    });
  }
  document.addEventListener('keydown',event=>{
    if(!drawer) return;
    if(event.key==='Escape'){event.preventDefault();closeDrawer();return;}
    if(event.key!=='Tab')return;
    const all=[...drawer.block.querySelectorAll('button:not(:disabled),input:not(:disabled),select:not(:disabled),textarea:not(:disabled),a[href],summary,[tabindex="0"]')].filter(visible);
    if(!all.length)return;
    const first=all[0],last=all.at(-1);
    if(event.shiftKey && document.activeElement===first){event.preventDefault();last.focus();}
    if(!event.shiftKey && document.activeElement===last){event.preventDefault();first.focus();}
  });
  if (!mount()) {
    const observer = new MutationObserver(()=>{if(mount())observer.disconnect();});
    observer.observe(document.body,{childList:true,subtree:true});
    window.addEventListener('pagehide',()=>observer.disconnect(),{once:true});
  }
})();
