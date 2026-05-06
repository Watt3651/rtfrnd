<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

header('Content-Type: text/css; charset=UTF-8');
?>
:root{<?= themeCssVariables() ?>}

*{box-sizing:border-box;margin:0;padding:0}

body{
  font-family:'Sarabun',sans-serif;
  background:var(--theme-page-bg);
  color:var(--theme-text);
  font-size:15px;
  min-height:100vh;
}

.app-shell{
  display:flex;
  align-items:stretch;
  min-height:100vh;
  width:100%;
  position:relative;
}

/* เก็บ checkbox นอก viewport เพื่อไม่ให้ซ้อนทับมุมซ้ายบน (บางเบราว์เซอร์ desktop อาจทำให้คลิกเมนูพลาด) */
.app-sidebar-state{
  position:fixed;
  left:-9999px;
  top:0;
  width:1px;
  height:1px;
  margin:0;
  opacity:0;
  overflow:hidden;
  clip:rect(0,0,0,0);
  clip-path:inset(50%);
  pointer-events:none;
  border:0;
  padding:0;
}

.sidebar{
  width:min(280px,88vw);
  flex-shrink:0;
  background:var(--theme-sidebar-bg);
  color:var(--theme-primary-text);
  display:flex;
  flex-direction:column;
  min-height:100vh;
  padding:18px 16px 22px;
  overflow:hidden;
}

.sidebar-brand{
  margin-bottom:14px;
  flex-shrink:0;
  position:relative;
  z-index:1;
}

.sidebar-brand-lockup{
  display:flex;
  flex-direction:column;
  gap:10px;
  text-decoration:none;
  color:inherit;
  outline-offset:3px;
  border-radius:10px;
  touch-action:manipulation;
}

.sidebar-brand-lockup:hover .sidebar-brand-name{color:var(--theme-sidebar-link-hover)}

.sidebar-logo-frame{
  display:block;
  background:transparent;
  border-radius:10px;
  padding:0;
  box-sizing:border-box;
}

.sidebar-logo{
  display:block;
  width:100%;
  max-height:76px;
  height:auto;
  object-fit:contain;
  object-position:left center;
}

.sidebar-brand-name{
  font-size:11px;
  font-weight:600;
  line-height:1.4;
  color:var(--theme-sidebar-link);
  letter-spacing:.01em;
}

.sidebar-heading{
  margin-bottom:12px;
  padding-bottom:14px;
  border-bottom:1px solid rgba(255,255,255,.12);
  flex-shrink:0;
  position:relative;
  z-index:1;
}

.sidebar-title{
  font-size:15px;
  font-weight:600;
  color:var(--theme-primary-text);
}

.sidebar-sub{
  font-size:12px;
  opacity:.78;
  margin-top:5px;
  line-height:1.45;
}

.sidebar-user{
  font-size:12px;
  opacity:.85;
  margin:-4px 0 14px;
  line-height:1.4;
  flex-shrink:0;
  position:relative;
  z-index:1;
}

.sidebar-nav{
  display:flex;
  flex-direction:column;
  gap:2px;
  flex:1 1 0%;
  min-height:0;
  overflow-y:auto;
  -webkit-overflow-scrolling:touch;
  padding-bottom:8px;
  position:relative;
  z-index:3;
  isolation:isolate;
}

.sidebar-link{
  display:block;
  padding:9px 12px;
  border-radius:8px;
  color:var(--theme-sidebar-link);
  text-decoration:none;
  font-size:13px;
  line-height:1.35;
  border:1px solid transparent;
  transition:background .15s ease,color .15s ease,border-color .15s ease;
  touch-action:manipulation;
  -webkit-tap-highlight-color:rgba(255,255,255,.12);
  position:relative;
  z-index:1;
}

.sidebar-link:hover{
  color:var(--theme-sidebar-link-hover);
  background:rgba(255,255,255,.07);
}

.sidebar-link.is-active{
  color:var(--theme-sidebar-link-hover);
  background:rgba(255,255,255,.12);
  border-color:rgba(255,255,255,.16);
  font-weight:600;
}

.sidebar-link.sidebar-link-muted{
  margin-top:8px;
  padding-top:12px;
  border-top:1px solid rgba(255,255,255,.12);
  color:rgba(255,255,255,.78);
}

.sidebar-link.sidebar-link-muted:hover{
  color:var(--theme-sidebar-link-hover);
  background:rgba(255,255,255,.05);
}

.sidebar-scrim{
  display:none;
  appearance:none;
  border:0;
  margin:0;
  padding:0;
  font:inherit;
  color:inherit;
  box-sizing:border-box;
  pointer-events:none;
}

.sidebar-scrim:focus-visible{
  outline:2px solid var(--theme-sidebar-link-hover);
  outline-offset:2px;
}

.app-main-column{
  flex:1;
  min-width:0;
  display:flex;
  flex-direction:column;
  min-height:100vh;
  background:var(--theme-page-bg);
}

.app-mobile-header{
  display:none;
  align-items:center;
  gap:12px;
  padding:10px 14px;
  background:var(--theme-surface);
  border-bottom:1px solid var(--theme-border-soft);
  position:sticky;
  top:0;
  z-index:40;
}

.sidebar-menu-btn{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  width:42px;
  height:42px;
  border-radius:10px;
  border:1px solid var(--theme-border-strong);
  background:var(--theme-surface);
  color:var(--theme-text);
  cursor:pointer;
  flex-shrink:0;
  font:inherit;
  margin:0;
  padding:0;
  box-sizing:border-box;
}

.sidebar-menu-btn:hover{background:var(--theme-surface-alt)}

.app-mobile-title{
  font-size:15px;
  font-weight:600;
  color:var(--theme-text);
  white-space:nowrap;
  overflow:hidden;
  text-overflow:ellipsis;
}

.app-main{
  flex:1;
  min-width:0;
}

@media (max-width:900px){
  .app-shell{display:block;position:relative}
  .sidebar{
    position:fixed;
    left:0;
    top:0;
    bottom:0;
    z-index:200;
    width:min(280px,88vw);
    max-width:100%;
    transform:translateX(-100%);
    transition:transform .22s ease;
    box-shadow:12px 0 40px rgba(8,21,35,.28);
    padding-top:16px;
  }
  #app-sidebar-toggle:checked ~ .sidebar{
    transform:translateX(0);
  }
  .sidebar-scrim{
    display:block;
    position:fixed;
    inset:0;
    z-index:150;
    margin:0;
    background:rgba(8,21,35,.48);
    cursor:pointer;
    opacity:0;
    visibility:hidden;
    transition:opacity .2s ease,visibility .2s ease;
    pointer-events:none;
  }
  #app-sidebar-toggle:checked ~ .sidebar-scrim{
    opacity:1;
    visibility:visible;
    pointer-events:auto;
  }
  /* กันแตะลิงก์ในเนื้อหาด้านหลังขณะเมนูเปิด (มิฉะนั้นคลิกครั้งแรกอาจไปโดนลิงก์ในหน้า เช่น Dashboard) */
  #app-sidebar-toggle:checked ~ .app-main-column .app-main{
    pointer-events:none;
    user-select:none;
  }
  .app-mobile-header{display:flex}
  .app-main-column{width:100%;min-height:0}
}

@media (min-width:901px){
  /* Grid แยกคอลัมน์ชัด — ลดการทับซ้อนระหว่าง sidebar กับเนื้อหาเมื่อมีเลเยอร์ใน main */
  .app-shell{
    display:grid;
    grid-template-columns:260px minmax(0,1fr);
    grid-template-rows:minmax(100vh,auto);
    align-items:stretch;
  }
  .app-shell>.sidebar{
    grid-column:1;
    grid-row:1;
    width:100%;
    max-width:none;
    position:relative;
    transform:none!important;
    z-index:50;
    isolation:isolate;
  }
  .app-shell>.app-main-column{
    grid-column:2;
    grid-row:1;
    min-width:0;
    width:auto;
    position:relative;
    z-index:0;
    isolation:isolate;
  }
  .sidebar-scrim{
    display:none!important;
    pointer-events:none!important;
  }
  .app-mobile-header{display:none!important}
}

body.tv-mode .app-sidebar-state,
body.tv-mode .sidebar,
body.tv-mode .sidebar-scrim,
body.tv-mode .app-mobile-header{
  display:none!important;
}

body.tv-mode .app-shell{
  display:block;
}

body.tv-mode .app-main-column{
  width:100%;
  min-height:100vh;
}

.container{
  max-width:1200px;
  margin:0 auto;
  padding:24px 20px;
}

.container.container-narrow{
  max-width:1080px;
}

.container.container-sm{
  max-width:1100px;
}

.container.container-lg{
  max-width:1280px;
}

.container.container-wide{
  max-width:1320px;
}

.container.container-xl{
  max-width:1360px;
}

.section,
.panel{
  background:var(--theme-surface);
  border:1px solid var(--theme-border-soft);
  border-radius:12px;
  padding:18px 20px;
  margin-bottom:18px;
}

.section-title{
  font-size:22px;
  font-weight:600;
  color:var(--theme-text);
  margin-bottom:14px;
  padding-bottom:8px;
  border-bottom:1px solid var(--theme-border-soft);
}

.section h2,
.panel h2{
  font-size:16px;
  margin-bottom:14px;
}

.section h3,
.panel h3{
  font-size:14px;
  margin-bottom:10px;
}

label,
.form-label{
  display:block;
  font-size:12px;
  color:var(--theme-text-muted);
  margin-bottom:4px;
}

input,
select,
textarea,
.form-control{
  width:100%;
  padding:9px 10px;
  border:1px solid var(--theme-border-strong);
  border-radius:8px;
  font-family:inherit;
  background:var(--theme-surface);
  color:var(--theme-text);
}

button,
.btn{
  padding:10px 16px;
  background:var(--theme-primary);
  color:var(--theme-primary-text);
  border:none;
  border-radius:8px;
  font-family:inherit;
  cursor:pointer;
}

button:hover,
.btn:hover{
  background:var(--theme-primary-hover);
}

.btn-secondary{
  background:var(--theme-neutral-button);
}

.btn-secondary:hover{
  background:var(--theme-text-muted);
}

.btn-danger{
  background:var(--theme-danger-button);
}

.btn-danger:hover{
  background:#7f2525;
}

table{
  width:100%;
  border-collapse:collapse;
  font-size:13px;
}

th,
td{
  padding:10px;
  border-bottom:1px solid var(--theme-border-table);
  text-align:left;
  vertical-align:top;
}

th{
  font-size:12px;
  color:var(--theme-text-muted);
  white-space:nowrap;
}

.msg{
  padding:10px 12px;
  border-radius:8px;
  margin-bottom:12px;
  font-size:13px;
}

.ok{
  background:var(--theme-success-bg);
  color:var(--theme-success-text);
}

.err{
  background:var(--theme-danger-bg);
  color:var(--theme-danger-text);
}

.warn{
  background:var(--theme-warning-bg);
  color:var(--theme-warning-text);
}

.hint,
.muted,
.source,
.row-meta,
.save-hint{
  font-size:12px;
  color:var(--theme-text-soft);
  line-height:1.6;
}

code{
  font-family:ui-monospace,SFMono-Regular,Menlo,monospace;
  background:var(--theme-surface-code);
  padding:2px 6px;
  border-radius:6px;
}

.pill{
  display:inline-block;
  padding:3px 8px;
  border-radius:999px;
  font-size:12px;
  background:var(--theme-surface-muted);
  color:var(--theme-primary);
}

.pill.risk{
  background:var(--theme-danger-bg);
  color:var(--theme-danger-text);
}

@media(max-width:1100px){
  table.responsive-table{
    display:block;
    overflow-x:auto;
    white-space:nowrap;
  }
}