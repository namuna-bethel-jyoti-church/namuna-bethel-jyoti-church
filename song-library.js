/* Searchable song library module for NAMUNA BETHEL JYOTI CHURCH.
   Loads song-library.json when the database file is added to the repository.
   Existing manually entered songs are left untouched. */
(()=> {
  const existing=document.getElementById('worship');
  if(!existing) return;
  const section=document.createElement('section');
  section.id='complete-song-library'; section.className='section';
  section.innerHTML='<h2>Complete Song Library</h2><p>Browse the church song collections. Draft entries are marked for review before publication.</p><div class="song-library-controls"><input id="librarySearch" type="search" placeholder="Search songs or lyrics / गीत खोज्नुहोस्" aria-label="Search songs"><select id="libraryCategory" aria-label="Filter by category"><option value="">All categories</option></select></div><p id="libraryStatus" class="song-library-status" role="status">Loading song library…</p><div id="libraryResults"></div>';
  existing.insertAdjacentElement('afterend',section);
  const style=document.createElement('style');
  style.textContent='#complete-song-library .song-library-controls{display:flex;gap:10px;flex-wrap:wrap;margin:16px 0}#complete-song-library input,#complete-song-library select{font:inherit;padding:12px;border:1px solid #d9e0e9;border-radius:9px;background:#fff}#complete-song-library input{flex:1;min-width:220px}#complete-song-library .library-record{background:#fff;border:1px solid #e5eaf1;border-radius:10px;padding:16px;margin:12px 0}#complete-song-library .library-record h3{margin:0 0 8px}#complete-song-library .library-meta{font-size:.78rem;color:#667085;display:flex;gap:8px;flex-wrap:wrap;margin-bottom:10px}#complete-song-library .library-tag{background:#f1f3f6;border-radius:20px;padding:3px 9px}#complete-song-library .library-lyrics{white-space:pre-wrap;line-height:1.9}#complete-song-library .library-warning{font-size:.85rem;color:#79551b;background:#fff8e8;border-radius:7px;padding:9px 12px;margin-top:10px}';
  document.head.appendChild(style);
  const search=section.querySelector('#librarySearch'),category=section.querySelector('#libraryCategory'),status=section.querySelector('#libraryStatus'),results=section.querySelector('#libraryResults');
  ['Hymns','Chorus','Praise Songs','Worship Songs','Hindi Worship Songs','English Worship Songs'].forEach(name=>{const o=document.createElement('option');o.value=name;o.textContent=name;category.appendChild(o);});
  let records=[];
  function render(){
    const q=search.value.trim().toLocaleLowerCase(),c=category.value;
    const filtered=records.filter(r=>(!c||r.category===c)&&(!q||((r.title||'')+' '+(r.lyrics_raw||'')).toLocaleLowerCase().includes(q)));
    results.replaceChildren();
    filtered.forEach(r=>{
      const card=document.createElement('article');card.className='library-record';
      const h=document.createElement('h3');h.textContent=r.title||'Untitled song';card.appendChild(h);
      const meta=document.createElement('div');meta.className='library-meta';
      [r.category,r.source_song_number?'Song no. '+r.source_song_number:null,r.source_pdf_page?'PDF page '+r.source_pdf_page:null,r.review_status||'Draft'].filter(Boolean).forEach(v=>{const tag=document.createElement('span');tag.className='library-tag';tag.textContent=v;meta.appendChild(tag);});
      card.appendChild(meta);
      const lyrics=document.createElement('div');lyrics.className='library-lyrics';lyrics.textContent=r.lyrics_raw||'Lyrics not yet entered.';card.appendChild(lyrics);
      if(r.notes){const note=document.createElement('div');note.className='library-warning';note.textContent=r.notes;card.appendChild(note);}
      results.appendChild(card);
    });
    status.textContent=filtered.length+' entries shown · '+records.length+' total records';
  }
  search.addEventListener('input',render);category.addEventListener('change',render);
  fetch('./song-library.json',{cache:'no-store'}).then(response=>{if(!response.ok)throw new Error('Database file not found');return response.json();}).then(data=>{records=Array.isArray(data.records)?data.records:[];render();}).catch(()=>{status.textContent='The searchable database file has not been uploaded yet. Your existing manually entered song sections above remain available.';});
})();