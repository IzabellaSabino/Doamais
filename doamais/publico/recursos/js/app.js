(function () {
    'use strict';

    // Menu lateral (mobile)
    var toggle = document.getElementById('menuToggle');
    var backdrop = document.getElementById('backdrop');
    if (toggle) toggle.addEventListener('click', function () { document.body.classList.toggle('menu-open'); });
    if (backdrop) backdrop.addEventListener('click', function () { document.body.classList.remove('menu-open'); });

    // Máscaras simples (CNPJ, CPF e telefone) nos formulários de cadastro
    var mascaras = {
        cnpj: function (v) {
            v = v.replace(/\D/g, '').slice(0, 14);
            return v.replace(/^(\d{2})(\d)/, '$1.$2').replace(/^(\d{2})\.(\d{3})(\d)/, '$1.$2.$3')
                    .replace(/\.(\d{3})(\d)/, '.$1/$2').replace(/(\d{4})(\d)/, '$1-$2');
        },
        cpf: function (v) {
            v = v.replace(/\D/g, '').slice(0, 11);
            return v.replace(/(\d{3})(\d)/, '$1.$2').replace(/(\d{3})(\d)/, '$1.$2').replace(/(\d{3})(\d{1,2})$/, '$1-$2');
        },
        telefone: function (v) {
            v = v.replace(/\D/g, '').slice(0, 11);
            if (v.length > 10) return v.replace(/^(\d{2})(\d{5})(\d{0,4}).*/, '($1) $2-$3');
            if (v.length > 6)  return v.replace(/^(\d{2})(\d{4})(\d{0,4}).*/, '($1) $2-$3');
            if (v.length > 2)  return v.replace(/^(\d{2})(\d*)/, '($1) $2');
            return v;
        }
    };
    mascaras['cnpj-ou-email'] = function (v) {
        return /^[\d.\/\-\s]*$/.test(v) ? mascaras.cnpj(v) : v;
    };
    document.querySelectorAll('[data-mascara]').forEach(function (campo) {
        var aplicar = mascaras[campo.getAttribute('data-mascara')];
        if (!aplicar) return;
        campo.addEventListener('input', function () { campo.value = aplicar(campo.value); });
        if (campo.value) campo.value = aplicar(campo.value);
    });

    // Cadastro de hospital: busca o CNPJ na Receita (BrasilAPI) e preenche os dados;
    // também avisa se o CNPJ ou o nome já têm cadastro no DoaMais.
    var formHosp = document.querySelector('[data-busca-hospital]');
    if (formHosp) {
        var campo = function (n) { return formHosp.querySelector('[name="' + n + '"]'); };
        var msg = function (n, texto, tipo) {
            var el = formHosp.querySelector('[data-msg="' + n + '"]');
            if (!el) return;
            el.textContent = texto || '';
            el.hidden = !texto;
            el.className = 'busca-msg' + (tipo ? ' busca-' + tipo : '');
        };
        var titulo = function (t) {
            return (t || '').toLowerCase().replace(/(^|\s)(\S)/g, function (m, a, b) { return a + b.toUpperCase(); })
                .replace(/\b(Da|De|Do|Das|Dos|E)\b/g, function (m) { return m.toLowerCase(); });
        };
        var preencher = function (el, valor, forcar) {
            if (el && valor && (forcar || !el.value.trim())) el.value = valor;
        };
        var jaCadastrado = function () {
            var cnpj = campo('cnpj').value.replace(/\D/g, '');
            var nome = campo('nome').value.trim();
            fetch(formHosp.getAttribute('data-busca-hospital') + '?cnpj=' + encodeURIComponent(cnpj) + '&nome=' + encodeURIComponent(nome))
                .then(function (r) { return r.json(); })
                .then(function (r) {
                    if (r.cnpj) msg('cnpj', 'Já existe um hospital cadastrado com este CNPJ.', 'erro');
                    if (r.nome) msg('nome', 'Já existe um hospital cadastrado com este nome. Confira se não é o mesmo.', 'aviso');
                }).catch(function () {});
        };
        var buscarCnpj = function () {
            var cnpj = campo('cnpj').value.replace(/\D/g, '');
            if (cnpj.length !== 14) return;
            msg('cnpj', 'Consultando a Receita Federal…', '');
            fetch('https://brasilapi.com.br/api/cnpj/v1/' + cnpj)
                .then(function (r) { if (!r.ok) throw new Error('nao encontrado'); return r.json(); })
                .then(function (d) {
                    preencher(campo('nome'), titulo(d.nome_fantasia || d.razao_social));
                    preencher(campo('endereco'), titulo([d.descricao_tipo_de_logradouro, d.logradouro, d.numero, d.bairro].filter(Boolean).join(' ')));
                    preencher(campo('cidade'), titulo(d.municipio), true);
                    preencher(campo('uf'), d.uf, true);
                    preencher(campo('email'), (d.email || '').toLowerCase());
                    var tel = (d.ddd_telefone_1 || '').replace(/\D/g, '');
                    if (tel && campo('telefone') && !campo('telefone').value.trim()) {
                        campo('telefone').value = tel; campo('telefone').dispatchEvent(new Event('input'));
                    }
                    var situacao = d.descricao_situacao_cadastral || '';
                    if (situacao && situacao.toUpperCase() !== 'ATIVA') {
                        msg('cnpj', 'Encontrado: ' + d.razao_social + ' — situação ' + situacao + ' na Receita. A administração vai conferir.', 'aviso');
                    } else {
                        msg('cnpj', 'Encontrado: ' + d.razao_social + (d.cnae_fiscal_descricao ? ' (' + d.cnae_fiscal_descricao + ')' : '') + '. Confira os dados abaixo.', 'ok');
                    }
                    jaCadastrado();
                })
                .catch(function () { msg('cnpj', 'Não encontramos este CNPJ na Receita. Confira o número ou preencha os dados manualmente.', 'aviso'); jaCadastrado(); });
        };
        campo('cnpj').addEventListener('input', function () {
            msg('cnpj', ''); if (this.value.replace(/\D/g, '').length === 14) buscarCnpj();
        });
        campo('nome').addEventListener('blur', function () { msg('nome', ''); jaCadastrado(); });
    }


    // Senha: botão "Mostrar", indicador de força e conferência da confirmação
    document.querySelectorAll('.form input[type="password"]').forEach(function (campo) {
        var env = document.createElement('span');
        env.className = 'senha-wrap';
        campo.parentNode.insertBefore(env, campo);
        env.appendChild(campo);
        var olho = document.createElement('button');
        olho.type = 'button'; olho.className = 'senha-olho'; olho.textContent = 'Mostrar';
        olho.setAttribute('aria-label', 'Mostrar ou ocultar a senha');
        olho.addEventListener('click', function () {
            var mostrar = campo.type === 'password';
            campo.type = mostrar ? 'text' : 'password';
            olho.textContent = mostrar ? 'Ocultar' : 'Mostrar';
        });
        env.appendChild(olho);
    });
    var novaSenha = document.querySelector('.form input[name="senha"][autocomplete="new-password"]');
    if (novaSenha) {
        var confirma = document.querySelector('.form input[name="senha_confirmacao"]');
        var dica = document.createElement('small');
        dica.className = 'senha-forca';
        novaSenha.closest('label').appendChild(dica);
        novaSenha.addEventListener('input', function () {
            var v = novaSenha.value, pontos = 0;
            if (v.length >= 8) pontos++;
            if (v.length >= 12) pontos++;
            if (/[a-z]/.test(v) && /[A-Z]/.test(v)) pontos++;
            if (/\d/.test(v)) pontos++;
            if (/[^A-Za-z0-9]/.test(v)) pontos++;
            if (!v) { dica.textContent = ''; return; }
            var nivel = v.length < 8 ? 'fraca' : (pontos >= 4 ? 'forte' : 'media');
            dica.className = 'senha-forca forca-' + nivel;
            dica.textContent = v.length < 8 ? 'Use pelo menos 8 caracteres.' : 'Senha ' + (nivel === 'media' ? 'média' : nivel) + (nivel === 'forte' ? '.' : ': misture letras, números e símbolos.');
        });
        if (confirma) {
            var aviso = document.createElement('small');
            aviso.className = 'senha-forca';
            confirma.closest('label').appendChild(aviso);
            var conferir = function () {
                if (!confirma.value) { aviso.textContent = ''; return; }
                var igual = confirma.value === novaSenha.value;
                aviso.className = 'senha-forca ' + (igual ? 'forca-forte' : 'forca-fraca');
                aviso.textContent = igual ? 'As senhas conferem.' : 'As senhas ainda não são iguais.';
            };
            confirma.addEventListener('input', conferir); novaSenha.addEventListener('input', conferir);
        }
    }

    // Login: lembrar e-mail/CNPJ neste aparelho (fica só no navegador; a senha nunca é guardada)
    var formLogin = document.querySelector('[data-lembrar]');
    if (formLogin) {
        var chave = 'doamais_login_' + formLogin.getAttribute('data-lembrar');
        var campoId = formLogin.querySelector('[name="identificador"]');
        var marca = formLogin.querySelector('[data-lembrar-check]');
        var salvo = null;
        try { salvo = localStorage.getItem(chave); } catch (e) {}
        if (salvo && !campoId.value) {
            campoId.value = salvo; marca.checked = true;
            campoId.dispatchEvent(new Event('input'));
            var senhaLogin = formLogin.querySelector('[name="senha"]');
            if (senhaLogin) senhaLogin.focus();
        }
        formLogin.addEventListener('submit', function () {
            try {
                if (marca.checked) localStorage.setItem(chave, campoId.value.trim());
                else localStorage.removeItem(chave);
            } catch (e) {}
        });
    }

    // Doação: busca o hemocentro/hospital em TODO o Brasil e completa os dados pelo CNPJ.
    //  1) hospitais já aprovados no DoaMais (têm CNPJ confirmado);
    //  2) hemocentros e hospitais do OpenStreetMap (nome, cidade, endereço; CNPJ quando o mapa informa);
    //  3) se a pessoa digitar um CNPJ, a Receita (BrasilAPI) devolve nome, endereço e cidade.
    var blocoLocal = document.querySelector('[data-local-doacao]');
    if (blocoLocal) {
        var lCampo = blocoLocal.querySelector('[data-local-campo]');
        var lLista = blocoLocal.querySelector('[data-local-lista]');
        var lEsc = blocoLocal.querySelector('[data-local-escolhido]');
        var lMsg = blocoLocal.querySelector('[data-local-msg]');
        var lPerto = blocoLocal.querySelector('[data-local-perto]');
        var hCnpj = blocoLocal.querySelector('[name="local_cnpj"]');
        var hCidade = blocoLocal.querySelector('[name="local_cidade"]');
        var hUf = blocoLocal.querySelector('[name="local_uf"]');
        var urlDoamais = blocoLocal.getAttribute('data-url-doamais');
        var padraoMsg = lMsg.textContent, tempo = null, seq = 0;

        var soDigitos = function (v) { return (v || '').replace(/\D/g, ''); };
        var fmtCnpj = function (v) { return mascaras.cnpj(v); };
        var titulo2 = function (t) {
            return (t || '').toLowerCase().replace(/(^|\s)(\S)/g, function (m, a, b) { return a + b.toUpperCase(); })
                .replace(/\b(Da|De|Do|Das|Dos|E)\b/g, function (m) { return m.toLowerCase(); });
        };
        var texto = function (tag, t, cls) { var el = document.createElement(tag); if (cls) el.className = cls; el.textContent = t; return el; };
        var fecharLista = function () { lLista.hidden = true; lLista.innerHTML = ''; };
        var cnpjValido = function (c) {
            if (c.length !== 14 || /^(\d)\1{13}$/.test(c)) return false;
            var calc = function (n) {
                var soma = 0, peso = n - 7;
                for (var i = 0; i < n; i++) { soma += parseInt(c[i], 10) * peso--; if (peso < 2) peso = 9; }
                var r = soma % 11; return r < 2 ? 0 : 11 - r;
            };
            return calc(12) === parseInt(c[12], 10) && calc(13) === parseInt(c[13], 10);
        };

        var escolher = function (h) {
            lCampo.value = h.nome;
            hCnpj.value = soDigitos(h.cnpj); hCidade.value = h.cidade || ''; hUf.value = h.uf || '';
            fecharLista();
            lEsc.innerHTML = ''; lEsc.hidden = false;
            var info = document.createElement('div');
            info.appendChild(texto('strong', h.nome));
            if (h.cnpj) info.appendChild(texto('small', 'CNPJ ' + fmtCnpj(h.cnpj) + (h.situacao ? ' · situação: ' + h.situacao : '')));
            else info.appendChild(texto('small', 'CNPJ não informado. Digite-o no campo acima para confirmar os dados (opcional).'));
            var loc = [h.endereco, [h.cidade, h.uf].filter(Boolean).join('/')].filter(Boolean).join(' · ');
            if (loc) info.appendChild(texto('small', loc));
            var trocar = texto('button', 'Trocar'); trocar.type = 'button';
            trocar.addEventListener('click', function () {
                lEsc.hidden = true; hCnpj.value = hCidade.value = hUf.value = ''; lCampo.value = ''; lCampo.focus(); lMsg.textContent = padraoMsg;
            });
            lEsc.appendChild(info); lEsc.appendChild(trocar);
        };

        var mostrarLista = function (itens, vazioTxt) {
            lLista.innerHTML = '';
            if (!itens.length) {
                lLista.appendChild(texto('li', vazioTxt || 'Nada encontrado. Digite o CNPJ do local para buscar na Receita.', 'vazio'));
            }
            itens.forEach(function (h) {
                var li = document.createElement('li');
                li.setAttribute('role', 'option');
                li.appendChild(texto('span', h.origem === 'doamais' ? 'Cadastrado no DoaMais' : (h.origem === 'receita' ? 'Receita Federal' : 'Mapa'), 'selo' + (h.origem === 'osm' ? ' osm' : '')));
                li.appendChild(texto('strong', h.nome));
                var det = [h.cnpj ? 'CNPJ ' + fmtCnpj(h.cnpj) : '', h.endereco, [h.cidade, h.uf].filter(Boolean).join('/')].filter(Boolean).join(' · ');
                if (det) li.appendChild(texto('small', det));
                li.addEventListener('mousedown', function (ev) { ev.preventDefault(); escolher(h); });
                lLista.appendChild(li);
            });
            lLista.hidden = false;
        };

        var buscarDoamais = function (q) {
            return fetch(urlDoamais + '?q=' + encodeURIComponent(q), { credentials: 'same-origin' })
                .then(function (r) { return r.ok ? r.json() : []; }).catch(function () { return []; });
        };
        var cnpjDeTags = function (t) {
            var bruto = t['ref:vatin'] || t['ref:CNPJ'] || t['ref:BR:CNPJ'] || t['cnpj'] || '';
            var d = soDigitos(bruto);
            return cnpjValido(d) ? d : '';
        };
        var lerOverpass = function (d, pontoLat, pontoLon) {
            var vistos = {};
            return (d.elements || []).map(function (el) {
                var t = el.tags || {};
                var la = el.lat || (el.center && el.center.lat), lo = el.lon || (el.center && el.center.lon);
                if (!t.name) return null;
                var h = { origem: 'osm', nome: t.name, cnpj: cnpjDeTags(t),
                          endereco: [t['addr:street'], t['addr:housenumber']].filter(Boolean).join(', '),
                          cidade: t['addr:city'] || '', uf: (t['addr:state'] || '').toUpperCase().slice(0, 2), lat: la, lon: lo };
                if (pontoLat != null && la && lo) {
                    var r = Math.PI / 180, x = (la - pontoLat) * r, y = (lo - pontoLon) * r;
                    var q = Math.sin(x / 2) * Math.sin(x / 2) + Math.cos(pontoLat * r) * Math.cos(la * r) * Math.sin(y / 2) * Math.sin(y / 2);
                    h.km = 12742 * Math.asin(Math.sqrt(q));
                    h.endereco = (h.km.toFixed(1).replace('.', ',') + ' km') + (h.endereco ? ' · ' + h.endereco : '');
                }
                return h;
            }).filter(function (h) {
                if (!h) return false;
                var k = h.nome + (h.lat || 0).toFixed(3) + (h.lon || 0).toFixed(3);
                return vistos[k] ? false : (vistos[k] = true);
            });
        };
        var overpass = function (consulta) {
            return fetch('https://overpass-api.de/api/interpreter', { method: 'POST', body: 'data=' + encodeURIComponent(consulta) })
                .then(function (r) { if (!r.ok) throw new Error('overpass'); return r.json(); });
        };
        var buscarMapaBrasil = function (q) {
            var re = q.replace(/[.*+?^${}()|[\]\\"]/g, '\\$&');
            var tipo = 'hemocentro|hemonúcleo|hemonucleo|banco de sangue|hemoterapia|pró-sangue|hemorio|hemoce|hemopa|hospital';
            var consulta = '[out:json][timeout:25];area["ISO3166-1"="BR"][admin_level=2]->.br;(' +
                'nwr(area.br)["healthcare"="blood_donation"]["name"~"' + re + '",i];' +
                'nwr(area.br)["amenity"="blood_donation"]["name"~"' + re + '",i];' +
                'nwr(area.br)["healthcare"="blood_donation"]["addr:city"~"' + re + '",i];' +
                'nwr(area.br)["name"~"' + re + '",i]["name"~"' + tipo + '",i]["amenity"~"hospital|clinic|blood_donation"];' +
                ');out center tags 25;';
            return overpass(consulta).then(function (d) { return lerOverpass(d); });
        };
        var buscarCnpjReceita = function (cnpj) {
            return fetch('https://brasilapi.com.br/api/cnpj/v1/' + cnpj)
                .then(function (r) { if (!r.ok) throw new Error('nao encontrado'); return r.json(); })
                .then(function (d) {
                    return { origem: 'receita', cnpj: cnpj, nome: titulo2(d.nome_fantasia || d.razao_social),
                             endereco: titulo2([d.descricao_tipo_de_logradouro, d.logradouro, d.numero, d.bairro].filter(Boolean).join(' ')),
                             cidade: titulo2(d.municipio), uf: d.uf, situacao: d.descricao_situacao_cadastral || '' };
                });
        };

        var pesquisar = function () {
            var q = lCampo.value.trim(), minha = ++seq;
            hCnpj.value = hCidade.value = hUf.value = ''; lEsc.hidden = true;
            if (q.length < 3) { fecharLista(); lMsg.textContent = padraoMsg; return; }
            var dig = soDigitos(q);
            if (dig.length === 14 && /^[\d.\/\-\s]+$/.test(q)) {
                lMsg.textContent = 'Consultando o CNPJ na Receita Federal…';
                buscarCnpjReceita(dig).then(function (h) {
                    if (minha !== seq) return;
                    lMsg.textContent = cnpjValido(dig) ? 'CNPJ encontrado. Toque no resultado para confirmar.' : 'Atenção: este CNPJ não passa na validação.';
                    mostrarLista([h]);
                }).catch(function () {
                    if (minha !== seq) return;
                    lMsg.textContent = 'Não encontramos este CNPJ na Receita. Confira o número.'; fecharLista();
                });
                return;
            }
            lMsg.textContent = 'Pesquisando em todos os hemocentros do Brasil…';
            var parcial = [];
            buscarDoamais(q).then(function (r) {
                if (minha !== seq) return;
                parcial = r; if (r.length) mostrarLista(r);
            });
            buscarMapaBrasil(q).then(function (mapa) {
                if (minha !== seq) return;
                var cnpjsDoamais = {}; parcial.forEach(function (h) { cnpjsDoamais[h.cnpj] = true; });
                var lista = parcial.concat(mapa.filter(function (h) { return !h.cnpj || !cnpjsDoamais[h.cnpj]; })).slice(0, 25);
                lMsg.textContent = lista.length ? lista.length + ' resultado(s). Escolha o local da sua doação.' : 'Nenhum resultado para "' + q + '".';
                mostrarLista(lista, 'Nenhum hemocentro encontrado com esse nome. Tente a cidade ou digite o CNPJ do local.');
            }).catch(function () {
                if (minha !== seq) return;
                lMsg.textContent = parcial.length ? 'Mostrando só os hospitais cadastrados no DoaMais (o mapa não respondeu).' : 'A busca no mapa não respondeu. Tente de novo ou digite o CNPJ do local.';
                if (!parcial.length) fecharLista();
            });
        };
        lCampo.addEventListener('input', function () { clearTimeout(tempo); tempo = setTimeout(pesquisar, 500); });
        lCampo.addEventListener('focus', function () { if (lLista.children.length) lLista.hidden = false; });
        lCampo.addEventListener('blur', function () { setTimeout(function () { lLista.hidden = true; }, 150); });

        // Se o formulário voltou com erro, mostra de novo o hemocentro escolhido
        if (hCnpj.value && lCampo.value) {
            escolher({ nome: lCampo.value, cnpj: hCnpj.value, cidade: hCidade.value, uf: hUf.value });
        }

        // Hemocentros perto de mim (todos, sem precisar digitar nada)
        lPerto.addEventListener('click', function () {
            if (!navigator.geolocation) { lMsg.textContent = 'Seu navegador não permite obter a localização.'; return; }
            lMsg.textContent = 'Obtendo sua localização…';
            navigator.geolocation.getCurrentPosition(function (pos) {
                var lat = pos.coords.latitude, lon = pos.coords.longitude;
                lMsg.textContent = 'Procurando hemocentros por perto…';
                var raio = function (km) {
                    var em = '(around:' + (km * 1000) + ',' + lat + ',' + lon + ')';
                    return overpass('[out:json][timeout:25];(nwr' + em + '["healthcare"="blood_donation"];nwr' + em + '["amenity"="blood_donation"];' +
                        'nwr' + em + '["name"~"hemocentro|hemonúcleo|hemonucleo|banco de sangue|hemoterapia",i];);out center tags 60;')
                        .then(function (d) { return lerOverpass(d, lat, lon).sort(function (a, b) { return a.km - b.km; }); });
                };
                raio(40).then(function (l) { return l.length ? l : raio(150); }).then(function (l) {
                    l = l.slice(0, 15);
                    lMsg.textContent = l.length ? 'Os ' + l.length + ' mais próximos de você. Escolha o local da sua doação.' : 'Nenhum hemocentro encontrado perto de você. Pesquise pelo nome ou CNPJ.';
                    mostrarLista(l, 'Nenhum hemocentro encontrado perto de você.');
                }).catch(function () { lMsg.textContent = 'A busca no mapa não respondeu agora. Tente de novo em instantes.'; });
            }, function (erro) {
                lMsg.textContent = erro.code === 1 ? 'Libere a localização no cadeado ao lado do endereço do site e tente de novo.' : 'Não foi possível descobrir sua localização.';
            }, { enableHighAccuracy: false, timeout: 15000, maximumAge: 300000 });
        });
    }

    // Início do doador: mapa com os hemocentros mais próximos (Leaflet + OpenStreetMap, sem chave de API)
    var secMapa = document.querySelector('[data-mapa-hemocentros]');
    if (secMapa) {
        var mTexto = secMapa.querySelector('[data-mapa-texto]');
        var mBotao = secMapa.querySelector('[data-mapa-botao]');
        var mCaixa = secMapa.querySelector('[data-mapa-caixa]');
        var mLista = secMapa.querySelector('[data-mapa-lista]');
        var LEAFLET = 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/';

        var carregarLeaflet = function () {
            return new Promise(function (ok, erro) {
                if (window.L) return ok();
                var css = document.createElement('link');
                css.rel = 'stylesheet'; css.href = LEAFLET + 'leaflet.min.css';
                document.head.appendChild(css);
                var js = document.createElement('script');
                js.src = LEAFLET + 'leaflet.min.js';
                js.onload = ok; js.onerror = erro;
                document.head.appendChild(js);
            });
        };
        var distanciaKm = function (a, b, c, d) {
            var r = Math.PI / 180, x = (c - a) * r, y = (d - b) * r;
            var h = Math.sin(x / 2) * Math.sin(x / 2) + Math.cos(a * r) * Math.cos(c * r) * Math.sin(y / 2) * Math.sin(y / 2);
            return 12742 * Math.asin(Math.sqrt(h));
        };
        var buscar = function (lat, lon, raioKm) {
            var r = raioKm * 1000, em = '(around:' + r + ',' + lat + ',' + lon + ')';
            var consulta = '[out:json][timeout:25];(' +
                'nwr' + em + '["healthcare"="blood_donation"];' +
                'nwr' + em + '["amenity"="blood_donation"];' +
                'nwr' + em + '["name"~"hemocentro|hemonúcleo|hemonucleo|banco de sangue|pró-sangue|hemorio|hemoce|hemopa",i];' +
                ');out center tags 60;';
            return fetch('https://overpass-api.de/api/interpreter', { method: 'POST', body: 'data=' + encodeURIComponent(consulta) })
                .then(function (resp) { if (!resp.ok) throw new Error('overpass'); return resp.json(); })
                .then(function (d) {
                    var vistos = {};
                    return d.elements.map(function (el) {
                        var la = el.lat || (el.center && el.center.lat), lo = el.lon || (el.center && el.center.lon);
                        if (!la || !lo) return null;
                        var t = el.tags || {};
                        return { nome: t.name || 'Ponto de doação de sangue', lat: la, lon: lo,
                                 end: [t['addr:street'], t['addr:housenumber'], t['addr:city']].filter(Boolean).join(', '),
                                 km: distanciaKm(lat, lon, la, lo) };
                    }).filter(function (x) {
                        if (!x) return false;
                        var k = x.nome + x.lat.toFixed(3) + x.lon.toFixed(3);
                        return vistos[k] ? false : (vistos[k] = true);
                    }).sort(function (a, b) { return a.km - b.km; }).slice(0, 5);
                });
        };
        var mostrar = function (lat, lon, locais) {
            mCaixa.hidden = false;
            var mapa = L.map(mCaixa).setView([lat, lon], 12);
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19, attribution: '&copy; colaboradores do <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
            }).addTo(mapa);
            L.circleMarker([lat, lon], { radius: 8, color: '#1d4ed8', fillColor: '#3b82f6', fillOpacity: .9 }).addTo(mapa).bindPopup('Você está aqui');
            var pontos = [[lat, lon]];
            locais.forEach(function (p) {
                var balao = document.createElement('span');
                balao.textContent = p.nome;
                L.circleMarker([p.lat, p.lon], { radius: 9, color: '#9b0c24', fillColor: '#d6142f', fillOpacity: .95 })
                    .addTo(mapa).bindPopup(balao);
                pontos.push([p.lat, p.lon]);
            });
            if (pontos.length > 1) mapa.fitBounds(pontos, { padding: [30, 30], maxZoom: 14 });
            setTimeout(function () { mapa.invalidateSize(); }, 200);
        };
        var listar = function (locais) {
            mLista.innerHTML = '';
            locais.forEach(function (p) {
                var li = document.createElement('li'), info = document.createElement('div');
                var nome = document.createElement('strong'), det = document.createElement('small');
                nome.textContent = p.nome;
                det.textContent = p.km.toFixed(1).replace('.', ',') + ' km' + (p.end ? ' · ' + p.end : '');
                info.appendChild(nome); info.appendChild(det);
                var a = document.createElement('a');
                a.href = 'https://www.google.com/maps/dir/?api=1&destination=' + p.lat + ',' + p.lon;
                a.target = '_blank'; a.rel = 'noopener noreferrer'; a.textContent = 'Como chegar';
                li.appendChild(info); li.appendChild(a); mLista.appendChild(li);
            });
        };
        var semResultado = function (lat, lon) {
            mTexto.textContent = 'Não encontramos hemocentros cadastrados no mapa perto de você.';
            var a = document.createElement('a');
            a.className = 'btn btn-outline'; a.target = '_blank'; a.rel = 'noopener noreferrer';
            a.href = 'https://www.google.com/maps/search/hemocentro/@' + lat + ',' + lon + ',12z';
            a.textContent = 'Procurar no Google Maps';
            mLista.innerHTML = ''; var li = document.createElement('li'); li.appendChild(a); mLista.appendChild(li);
        };
        var iniciar = function () {
            mBotao.disabled = true; mTexto.textContent = 'Obtendo sua localização…';
            if (!navigator.geolocation) { mTexto.textContent = 'Seu navegador não permite obter a localização.'; mBotao.disabled = false; return; }
            navigator.geolocation.getCurrentPosition(function (pos) {
                var lat = pos.coords.latitude, lon = pos.coords.longitude;
                mTexto.textContent = 'Procurando hemocentros por perto…';
                Promise.all([carregarLeaflet(), buscar(lat, lon, 30)]).then(function (r) {
                    return r[1].length ? r[1] : buscar(lat, lon, 120);
                }).then(function (locais) {
                    mBotao.hidden = true;
                    if (!locais.length) { semResultado(lat, lon); return; }
                    mTexto.textContent = 'Mais próximo: ' + locais[0].nome + ' (' + locais[0].km.toFixed(1).replace('.', ',') + ' km).';
                    return carregarLeaflet().then(function () { mostrar(lat, lon, locais); listar(locais); });
                }).catch(function () {
                    mTexto.textContent = 'Não foi possível carregar o mapa agora. Tente de novo em instantes.';
                    mBotao.disabled = false;
                });
            }, function (erro) {
                mTexto.textContent = erro.code === 1
                    ? 'Sem a permissão de localização não conseguimos mostrar o mapa. Libere o acesso no cadeado ao lado do endereço do site e tente de novo.'
                    : 'Não foi possível descobrir sua localização. Tente de novo.';
                mBotao.disabled = false;
            }, { enableHighAccuracy: false, timeout: 15000, maximumAge: 300000 });
        };
        mBotao.addEventListener('click', iniciar);
        // Se o navegador já tem a permissão concedida, mostra o mapa sem precisar clicar.
        if (navigator.permissions && navigator.permissions.query) {
            navigator.permissions.query({ name: 'geolocation' }).then(function (st) { if (st.state === 'granted') iniciar(); }).catch(function () {});
        }
    }

    // Some com as mensagens flash após alguns segundos
    var flashes = document.querySelector('.flashes');
    if (flashes) setTimeout(function () { flashes.style.transition = 'opacity .5s'; flashes.style.opacity = '0'; setTimeout(function () { flashes.remove(); }, 600); }, 6000);
})();
