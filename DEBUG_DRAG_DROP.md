# 🔍 DEBUG: Drag & Drop não funciona

## 🧪 TESTE PASSO A PASSO

### 1. **Abrir Console do Navegador**
```
1. Acesse: http://localhost/epbonssonhos/admin/hero-slider
2. Pressione F12
3. Vá para aba "Console"
4. Recarregue a página (Ctrl + R)
```

### 2. **Verificar Logs de Inicialização**

Você deve ver estas mensagens no console:

```
✅ Esperado:
🎬 Inicializando Hero Slider Drag & Drop...
slidesList encontrado: div#slidesList
Número de slides: 3
✅ Sortable.js carregado
✅ Sortable inicializado com sucesso!
Handles encontrados: 3
```

---

## 🔍 DIAGNÓSTICO POR SINTOMA

### ❌ Sintoma 1: "Elemento #slidesList não encontrado!"
**Problema:** HTML não está sendo renderizado

**Verificar:**
```
1. F12 → Elements
2. Procurar por id="slidesList"
3. Se não existir, verificar:
   - Há slides criados?
   - Está na URL correta?
```

---

### ❌ Sintoma 2: "Nenhum slide encontrado!"
**Problema:** Slides não têm classe `.slide-item`

**Verificar HTML:**
```html
<!-- Deve ter: -->
<div class="slide-item" data-id="1">
    <div class="slide-drag-handle">...</div>
    ...
</div>
```

---

### ❌ Sintoma 3: "Sortable.js não carregado!"
**Problema:** CDN não carregou

**Soluções:**
```
1. Verificar conexão com internet
2. Abrir F12 → Network
3. Procurar por "Sortable.min.js"
4. Se 404 ou erro, CDN está bloqueado
```

**Solução Alternativa:**
Baixar Sortable.js localmente:
```
1. Download: https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js
2. Salvar em: public/assets/js/sortable.min.js
3. Trocar script src para: <?= $asset('js/sortable.min.js') ?>
```

---

### ❌ Sintoma 4: Handle não responde ao mouse
**Problema:** CSS está bloqueando eventos

**Verificar no console:**
```javascript
// Colar no console:
document.querySelectorAll('.slide-drag-handle').forEach(h => {
    console.log('Handle:', h);
    console.log('cursor:', getComputedStyle(h).cursor);
    console.log('pointer-events:', getComputedStyle(h).pointerEvents);
});
```

**Esperado:**
```
cursor: "grab"
pointer-events: "auto"
```

---

### ❌ Sintoma 5: Drag inicia mas não move
**Problema:** Elemento está com position fixed ou z-index conflitante

**Verificar no console:**
```javascript
// Quando tentar arrastar, ver se aparece:
🎯 Drag iniciado - Item: 1

// Se não aparecer, handle não está funcionando
```

---

## 🔧 CORREÇÕES RÁPIDAS

### Correção 1: Verificar data-id nos slides
```javascript
// No console:
document.querySelectorAll('.slide-item').forEach(item => {
    console.log('ID:', item.dataset.id);
});

// Deve mostrar:
ID: 1
ID: 2
ID: 3
```

### Correção 2: Testar Sortable manualmente
```javascript
// No console (após página carregar):
const list = document.getElementById('slidesList');
const sortable = Sortable.create(list, {
    animation: 150,
    onEnd: () => console.log('Movido!')
});

// Tentar arrastar qualquer slide
// Se funcionar, problema é no handle
```

### Correção 3: Remover handle temporariamente
```javascript
// Editar no código, trocar:
handle: '.slide-drag-handle',

// Por:
// handle: '.slide-drag-handle',  // ← Comentar

// Agora deve poder arrastar o card inteiro
// Se funcionar, problema é no handle
```

---

## 📋 CHECKLIST DE VERIFICAÇÃO

Marque o que você vê no console:

- [ ] "🎬 Inicializando Hero Slider Drag & Drop..."
- [ ] "slidesList encontrado: div#slidesList"
- [ ] "Número de slides: X" (onde X > 0)
- [ ] "✅ Sortable.js carregado"
- [ ] "✅ Sortable inicializado com sucesso!"
- [ ] "Handles encontrados: X"

Quando tentar arrastar:

- [ ] Cursor muda para "grab" ao passar mouse no handle
- [ ] Cursor muda para "grabbing" ao clicar
- [ ] Console mostra: "🎯 Drag iniciado - Item: X"
- [ ] Slide move visualmente
- [ ] Console mostra: "🎯 Drag finalizado - De: X Para: Y"

---

## 🚨 ERRO COMUM: "Uncaught TypeError"

### Se aparecer erro JavaScript:

**1. Sortable is not defined**
```
Problema: CDN não carregou
Solução: Verificar Network tab, baixar localmente
```

**2. Cannot read property 'querySelectorAll' of null**
```
Problema: slidesList é null
Solução: Verificar se há slides cadastrados
```

**3. evt.item is undefined**
```
Problema: Evento não tem item
Solução: Versão do Sortable incompatível
```

---

## 📸 TIRE PRINTS

### Se nada funcionar, tirar prints de:

1. **Console completo** (F12 → Console)
2. **Network tab** com "Sortable.min.js"
3. **Elements tab** mostrando `<div id="slidesList">`
4. **CSS aplicado** no `.slide-drag-handle`

---

## 🆘 TESTE SIMPLIFICADO

Cole este código no console após carregar a página:

```javascript
console.log('=== DIAGNÓSTICO DRAG & DROP ===');
console.log('1. slidesList existe?', !!document.getElementById('slidesList'));
console.log('2. Número de slides:', document.querySelectorAll('.slide-item').length);
console.log('3. Número de handles:', document.querySelectorAll('.slide-drag-handle').length);
console.log('4. Sortable disponível?', typeof Sortable !== 'undefined');

const handles = document.querySelectorAll('.slide-drag-handle');
handles.forEach((h, i) => {
    console.log(`5.${i+1}. Handle ${i+1} cursor:`, getComputedStyle(h).cursor);
});

console.log('=== FIM DIAGNÓSTICO ===');
```

**Me envie o resultado deste teste!**

---

## 💡 SOLUÇÃO ALTERNATIVA

Se NADA funcionar, use esta versão simplificada:

```html
<!-- Substituir o script completo por: -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
window.addEventListener('load', function() {
    const el = document.getElementById('slidesList');
    if (el) {
        Sortable.create(el, {
            animation: 150,
            onEnd: function (evt) {
                alert('Movido de ' + evt.oldIndex + ' para ' + evt.newIndex);
            }
        });
    } else {
        alert('slidesList não encontrado!');
    }
});
</script>
```

Se isso funcionar, o problema está no código mais complexo.

---

**EXECUTE ESTES TESTES E ME DIGA O QUE APARECE NO CONSOLE!** 🔍
