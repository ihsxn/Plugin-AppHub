<style>
.ma{--fg:#19293c;--sub:#45566a;--link:#125697;--surface:#fff;--line:#63768a;--soft:#d5dde6;--err:#a62721;max-width:70rem;margin:1rem auto 4rem;container-type:inline-size;font:1rem/1.55 system-ui,sans-serif;color:var(--fg);overflow-wrap:anywhere}
[data-bs-theme="dark"] .ma{--fg:#f0f4fa;--sub:#cbd7e5;--link:#a6d5ff;--surface:#1d2939;--line:#a6b8c9;--soft:#52657a;--err:#ffafa4}
.ma *{box-sizing:border-box;min-width:0;scroll-margin:6rem 0}
.ma h1,.ma h2{color:var(--fg);font-weight:700;line-height:1.25;margin:.6rem 0 1rem}
.ma h1{font-size:clamp(1.65rem,3vw,2.15rem)}
.ma h2{font-size:1.28rem}
.ma p{margin:.5rem 0 1rem}
.ma small{color:var(--sub);display:block;margin-top:.45rem;font-size:.94rem}
.ma a,.ma button,.ma input[type=file],.ma input[type=checkbox],.ma label{cursor:pointer}
.ma a,.ma .ma-btn{display:inline-flex;align-items:center;min-height:44px;color:var(--link);font:inherit;font-weight:600;text-decoration:underline;text-underline-offset:.2em;white-space:normal}
.ma a:hover{text-decoration-thickness:2px}
.ma .ma-btn{justify-content:center;text-decoration:none;padding:.65rem 1.2rem;min-height:48px;color:var(--fg);background:var(--surface);border:1px solid var(--line);border-radius:5px}
.ma .ma-btn:hover{border-color:var(--link);box-shadow:inset 0 0 0 1px var(--link)}
.ma .ma-btn.main{color:white;background:#125697;border-color:#125697}
.ma .ma-btn.main:hover{background:#0b447b}
.ma .ma-btn:active{box-shadow:inset 0 0 0 2px currentColor}
.ma button:disabled{cursor:not-allowed;background:#45566a}
.ma :focus-visible{outline:3px solid var(--link);outline-offset:4px}
.ma .ma-panel{margin:1.5rem 0;background:var(--surface);padding:clamp(1rem,3vw,2rem);border:1px solid var(--soft);border-radius:7px}
.ma .ma-row,.ma .ma-actions,.ma .ma-check{display:flex;flex-wrap:wrap;align-items:center;gap:1rem}
.ma .ma-row{justify-content:space-between}
.ma .ma-actions:not(:empty){margin-top:1.25rem}
.ma .ma-grid,.ma .ma-fields,.ma dl{display:grid;gap:1.5rem}
.ma .ma-grid{grid-template-columns:minmax(0,2fr) minmax(15rem,1fr);gap:2.5rem}
.ma .ma-fields{grid-template-columns:1fr 1fr}
.ma aside{padding:1rem 0 0 1.7rem;border-inline-start:1px solid var(--soft)}
.ma aside p{color:var(--sub)}
.ma label{display:block;font-weight:600;margin:1.15rem 0 .55rem}
.ma input:not([type=hidden],[type=checkbox]),.ma textarea{font:inherit;color:inherit;background:var(--surface);border:1px solid var(--line);border-radius:4px;padding:.7rem;min-height:48px;width:100%;max-width:100%;display:block}
.ma input::file-selector-button{cursor:pointer;padding:.3rem .6rem;margin-inline-end:.8rem}
.ma input[type=checkbox]{width:1.3rem;height:1.3rem;accent-color:#125697}
.ma .ma-check{min-height:44px;flex-wrap:nowrap}
.ma progress{width:100%;margin-top:1rem;accent-color:#125697}
.ma .ma-error:not(:empty){color:var(--err);font-weight:600}
.ma .ma-error:empty{display:none}
.ma input[aria-invalid=true],.ma textarea[aria-invalid=true]{border-color:var(--err)}
.ma .ma-message{font-weight:600}
.ma dl{grid-template-columns:10rem minmax(0,1fr);gap:1rem;margin-block:1rem}
.ma dt{font-weight:600;color:var(--sub)}
.ma dd{margin:0}
.ma .ma-note{white-space:pre-line}
.ma code{font:1rem/1.6 monospace;white-space:normal;user-select:all;color:inherit}
.ma table{width:100%;border-collapse:collapse;color:inherit}
.ma td,.ma th{padding:.8rem .6rem;text-align:left;border-bottom:1px solid var(--soft)}
.ma thead{color:var(--sub)}
.ma .ma-key{display:none}
@container (max-width:51rem){
 .ma .ma-grid{grid-template-columns:1fr;gap:1rem}
 .ma aside{padding:1rem 0;border:0;border-top:1px solid var(--soft)}
 .ma table,.ma tbody,.ma tr,.ma td,.ma th{display:block;padding:.25rem 0;border:0}
 .ma thead{position:absolute;width:1px;height:1px;clip-path:inset(50%);overflow:hidden}
 .ma tr{border-bottom:1px solid var(--soft);padding-block:.85rem}
 .ma th{font-size:1.2rem}
 .ma .ma-key{display:inline-block;color:var(--sub);width:min(40%,10rem)}
}
@container (max-width:36rem){
 .ma .ma-fields,.ma dl{grid-template-columns:1fr;gap:.2rem}
 .ma dt:not(:first-child){margin-top:.8rem}
 .ma .ma-actions{gap:.5rem}
 .ma .ma-actions>*{width:100%;justify-content:center}
}
.ma .ma-app{padding:1rem 0}.ma .ma-app+.ma-app{border-top:1px solid var(--soft)}.ma-app h2,.ma-app small{margin:0}.ma select{font:inherit;color:var(--fg);background:var(--surface);min-height:48px;border:1px solid var(--line);border-radius:5px;width:100%;padding:.6rem}
</style>
