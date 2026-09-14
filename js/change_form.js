/* OneClick change template form: DOM-safe preview modal */
(function () {
   'use strict';

   var L = window.OneClickChangePreview || {};

   function notSet() {
      return L.not_set || 'Not set';
   }

   function fieldText(fieldName) {
      var el = jQuery('[name="' + fieldName + '"]');
      if (el.length === 0) {
         return notSet();
      }
      if (el.is('select')) {
         var txt = el.find('option:selected').text();
         if (txt && txt.trim() !== '') {
            return txt;
         }
      }
      var s2 = el.next('.select2-container');
      if (s2.length > 0) {
         var rendered = s2.find('.select2-selection__rendered').text();
         if (rendered && rendered.trim() !== '') {
            return rendered;
         }
      }
      var val = el.val();
      return (val !== undefined && val !== null && String(val).trim() !== '')
         ? String(val)
         : notSet();
   }

   function stripHtml(html) {
      if (!html) {
         return '';
      }
      var doc = new DOMParser().parseFromString(String(html), 'text/html');
      return doc.body ? (doc.body.textContent || '') : '';
   }

   function addRow(tbody, label, value, preWrap) {
      var tr = document.createElement('tr');
      var th = document.createElement('th');
      th.textContent = label;
      var td = document.createElement('td');
      if (preWrap) {
         td.style.whiteSpace = 'pre-wrap';
      }
      td.textContent = value;
      tr.appendChild(th);
      tr.appendChild(td);
      tbody.appendChild(tr);
   }

   window.previewChangeTemplate = function () {
      try {
         if (typeof tinyMCE !== 'undefined') {
            tinyMCE.triggerSave();
         }

         var name = jQuery('[name="change_name"]').val() || notSet();
         var contentRaw = jQuery('[name="change_content"]').val() || '';
         var content = stripHtml(contentRaw);
         if (!content.trim()) {
            content = notSet();
         }

         var h = jQuery('[name="duration_hours"]').val() || 0;
         var m = jQuery('[name="duration_minutes"]').val() || 0;
         var duration = h + ' ' + (L.hour || 'hour') + ' ' + m + ' ' + (L.minute || 'minute');

         function richField(fieldName) {
            var raw = jQuery('[name="' + fieldName + '"]').val() || '';
            var text = stripHtml(raw);
            return text.trim() ? text : notSet();
         }

         var existing = document.getElementById('oneclick-change-preview-modal');
         if (existing) {
            existing.remove();
         }

         var overlay = document.createElement('div');
         overlay.id = 'oneclick-change-preview-modal';
         overlay.className = 'modal fade show';
         overlay.style.display = 'block';
         overlay.style.backgroundColor = 'rgba(0, 0, 0, 0.5)';
         overlay.setAttribute('tabindex', '-1');
         overlay.setAttribute('role', 'dialog');
         overlay.setAttribute('aria-modal', 'true');

         var dialog = document.createElement('div');
         dialog.className = 'modal-dialog modal-lg modal-dialog-scrollable';
         dialog.setAttribute('role', 'document');

         var modalContent = document.createElement('div');
         modalContent.className = 'modal-content';

         var header = document.createElement('div');
         header.className = 'modal-header';
         var title = document.createElement('h5');
         title.className = 'modal-title';
         title.textContent = L.preview_title || 'Change Preview';
         var closeX = document.createElement('button');
         closeX.type = 'button';
         closeX.className = 'btn-close';
         closeX.setAttribute('aria-label', L.close || 'Close');
         closeX.addEventListener('click', function () { overlay.remove(); });
         header.appendChild(title);
         header.appendChild(closeX);

         var body = document.createElement('div');
         body.className = 'modal-body';
         var table = document.createElement('table');
         table.className = 'tab_cadre_fixe';
         table.style.width = '100%';
         var tbody = document.createElement('tbody');
         addRow(tbody, L.entity || 'Entity', fieldText('entities_id'));
         addRow(tbody, L.title || 'Title', name);
         addRow(tbody, L.category || 'Category', fieldText('itilcategories_id'));
         addRow(tbody, L.priority || 'Priority', fieldText('priority'));
         addRow(tbody, L.urgency || 'Urgency', fieldText('urgency'));
         addRow(tbody, L.impact || 'Impact', fieldText('impact'));
         addRow(tbody, L.status || 'Status', fieldText('status'));
         addRow(tbody, L.assigned_group || 'Assigned Group', fieldText('_groups_id_assign'));
         addRow(tbody, L.assigned_user || 'Assigned User', fieldText('_users_id_assign'));
         addRow(tbody, L.location || 'Location', fieldText('locations_id'));
         addRow(tbody, L.duration || 'Duration', duration);
         addRow(tbody, L.description || 'Description', content);
         addRow(tbody, L.impact_analysis || 'Impact Analysis', richField('impactcontent'));
         addRow(tbody, L.control_list || 'Control list', richField('controlistcontent'));
         addRow(tbody, L.deployment_plan || 'Deployment plan', richField('rolloutplancontent'));
         addRow(tbody, L.backup_plan || 'Backup plan', richField('backoutplancontent'));
         addRow(tbody, L.checklist || 'Checklist', jQuery('[name="checklistcontent"]').val() || notSet(), true);
         table.appendChild(tbody);
         body.appendChild(table);

         var footer = document.createElement('div');
         footer.className = 'modal-footer';
         var closeBtn = document.createElement('button');
         closeBtn.type = 'button';
         closeBtn.className = 'btn btn-secondary';
         closeBtn.textContent = L.close || 'Close';
         closeBtn.addEventListener('click', function () { overlay.remove(); });
         footer.appendChild(closeBtn);

         modalContent.appendChild(header);
         modalContent.appendChild(body);
         modalContent.appendChild(footer);
         dialog.appendChild(modalContent);
         overlay.appendChild(dialog);
         overlay.addEventListener('click', function (e) {
            if (e.target === overlay) {
               overlay.remove();
            }
         });
         document.body.appendChild(overlay);
      } catch (e) {
         alert((L.preview_error || 'Preview error') + ': ' + e.message);
         console.error(e);
      }
   };
})();
