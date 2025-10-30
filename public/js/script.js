document.addEventListener('DOMContentLoaded',function(){
setTimeout(function(){document.querySelectorAll('.alert').forEach(function(alert){bootstrap.Alert.getOrCreateInstance(alert).close();});},5000);
document.querySelectorAll('.btn-copy').forEach(function(btn){btn.addEventListener('click',function(){navigator.clipboard.writeText(this.getAttribute('data-copy')).then(()=>alert('Copied!'));});});
});
