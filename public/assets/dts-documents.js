(function () {
    'use strict';
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-dts-autogrow]').forEach(textarea => {
            const resize = () => { textarea.style.height = 'auto'; textarea.style.height = Math.min(textarea.scrollHeight,288) + 'px'; };
            textarea.addEventListener('input',resize); resize();
        });
        document.querySelectorAll('[data-dts-reference]').forEach(root => {
            const select = root.querySelector('select');
            const label = root.querySelector('label');
            if (!select || select.required) return;
            const details = document.createElement('details'); details.className='dts-selection dts-reference';
            const summary = document.createElement('summary'); summary.id=select.id+'-trigger';
            const panel = document.createElement('div'); panel.className='dts-selection-panel'; panel.id=select.id+'-panel';
            const search = document.createElement('input'); search.type='search';search.className='form-control';search.placeholder='Search document number or title';search.setAttribute('aria-label','Search related documents');
            const empty=document.createElement('div');empty.className='form-text';empty.setAttribute('role','status');
            select.before(details);details.append(summary,panel);panel.append(search,select,empty);select.size=5;
            label.id=select.id+'-label';summary.setAttribute('aria-labelledby',label.id+' '+summary.id);summary.setAttribute('aria-controls',panel.id);summary.setAttribute('aria-expanded','false');
            select.setAttribute('aria-label','Document reference');
            if(select.getAttribute('aria-invalid')==='true'){summary.setAttribute('aria-invalid','true');summary.setAttribute('aria-describedby',select.getAttribute('aria-describedby'));}
            const options=[...select.options];
            const update=()=>{summary.textContent=select.value?select.selectedOptions[0].textContent.trim():'Search related documents';};
            search.addEventListener('input',()=>{const query=search.value.trim().toLocaleLowerCase();options.forEach(option=>{option.hidden=!!option.value&&!option.textContent.toLocaleLowerCase().includes(query);});empty.textContent=options.some(option=>option.value&&!option.hidden)?'':'No documents match your search.';});
            details.addEventListener('toggle',()=>{summary.setAttribute('aria-expanded',String(details.open));if(details.open)search.focus();});
            select.addEventListener('change',()=>{update();details.open=false;summary.focus();});
            label.addEventListener('click',event=>{event.preventDefault();details.open=true;search.focus();});
            details.addEventListener('keydown',event=>{if(event.key==='Escape'){event.preventDefault();details.open=false;summary.focus();}if(event.key==='ArrowDown'&&event.target===search){event.preventDefault();select.focus();}});
            document.addEventListener('click',event=>{if(details.open&&!details.contains(event.target)&&event.target!==label)details.open=false;});
            update();
        });
        // Decorate existing detail file controls without replacing a name, required flag or accept policy.
        const uploadScope=document.querySelector('[data-dts-document-upload-limit]');
        if(uploadScope){
            uploadScope.querySelectorAll('input[type=file]').forEach(input=>{
                const wrapper=input.parentElement;
                if(input.closest('[data-dts-upload]'))return;
                wrapper.classList.add('dts-upload-control');wrapper.setAttribute('data-dts-upload','');wrapper.dataset.maxBytes=uploadScope.dataset.dtsDocumentUploadLimit;
                wrapper.dataset.extensions=input.accept.split(',').filter(value=>value.trim().startsWith('.')).map(value=>value.trim().slice(1)).join(',');
                const name=document.createElement('div');name.className='dts-upload-name';name.setAttribute('role','status');name.setAttribute('data-dts-upload-name','');
                const remove=document.createElement('button');remove.type='button';remove.className='dts-link-button';remove.textContent='Remove file';remove.hidden=true;remove.setAttribute('data-dts-upload-remove','');
                const error=document.createElement('div');error.className='invalid-feedback';error.id=input.id+'-upload-error';error.setAttribute('role','alert');error.setAttribute('data-dts-upload-error','');
                input.setAttribute('aria-describedby',[input.getAttribute('aria-describedby'),error.id].filter(Boolean).join(' '));wrapper.append(name,remove,error);
                let hint=wrapper.querySelector('.form-text');if(!hint){hint=document.createElement('div');hint.className='form-text';wrapper.append(hint);}hint.textContent='Accepted: '+wrapper.dataset.extensions.toUpperCase()+'. Maximum '+(Number(wrapper.dataset.maxBytes)/1048576)+' MB.';
            });
            uploadScope.querySelectorAll('input[required][id],textarea[required][id],select[required][id]').forEach(input=>{const label=[...uploadScope.querySelectorAll('label[for]')].find(label=>label.htmlFor===input.id);if(label&&!label.querySelector('.dts-field-required')){const mark=document.createElement('span');mark.className='dts-field-required';mark.setAttribute('aria-hidden','true');mark.textContent=' *';label.append(mark);}});
            if(window.DtsUI)DtsUI.init(uploadScope);
        }
    });
})();
