<?php
require_once 'preferencias.php';
require_once 'paises_idiomas.php';

$pagina = <<<HTML
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="favicon.png">
    <title>EasyCookies - Gerador de Presell de Cookies</title>

    <style>
        * {box-sizing: border-box}

        .body {
            font-family: Arial, Helvetica, sans-serif;
            color: #1d2d44;
            margin: 0px;
            background-color:  #121b22;
        }

        .divtitulo {
            background-color: black;
            color: white;
            padding: 3px 15px;
            width: 100%;
        }

        .tituloh1 {
          color: #a3cef1;
        }

        label {
            color: #94a0a8;
        }
        
        input[type="text"], textarea {
            width: 100%;
            padding: 10px;
            font-size: 1rem; 
            margin-top: 5px;
            margin-bottom: 20px;
            outline: none; 
            border-radius: 6px;
            border: 0px;
            color: white; 
            background-color: #2b3942; 
        }

        input[type="text"]:focus, textarea:focus {
          outline: none; 
          box-shadow: 0 0 5px rgba(165, 205, 238, 1); 
        }

        input[type="color"] {
            margin-top: 5px;
            margin-bottom: 20px;
            cursor: pointer;
        }

        input[type="color"]:focus {
          outline: none; 
          box-shadow: 0 0 5px rgba(165, 205, 238, 1); 
        }


        input[type="checkbox"] {
            cursor: pointer;
        }

        input[type="submit"] {
            padding: 10px 20px;
            background-color: #0052BD;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold; 
        }

        input[type="submit"]:hover {
            cursor: pointer;
            filter: brightness(0.85);
        }

        select {
            width: 300px; 
            padding: 10px; 
            border-radius: 4px; 
            margin-top: 5px;
            margin-bottom: 20px;
            font-size: 1rem; 
            color: white; 
            appearance: none; 
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
            background-color: #2b3942; 

        }
        
        select:focus {
          outline: none; 
          box-shadow: 0 0 5px rgba(165, 205, 238, 1); 
        }

        .custom-select {
          position: relative;
          width: 300px;
        }

        .custom-select::after {
          content: "▼";  
          position: absolute;
          top: 38%;
          right: 10px;
          transform: translateY(-50%);
          pointer-events: none;
          font-size: 0.8rem;
          color: white;
        }

        h1 {
          color: #1d2d44;
          color: #a3cef1;
            
        }

        .tab {
            margin: 20px 5px 10px 20px;
            border-radius: 25px;
            float: left;
            background-color: #1f2c34;
            width: 270px;
            padding: 10px 0px 0px 15px;
            height: 340px;
        }

        .tabcontent {
            float: left;
            height: 780px;
            padding: 0px 20px;
            border-left: none;
            background-color: #121b22; 
            width: 60%;
        }
        
        .tabtitles {
            color: #858585;
            margin-top: 15px;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .tab button {
            display: block;
            background-color: inherit;
            color: #94a0a8; 
            padding: 15px 15px;
            width: 100%;
            border: none;
            outline: none;
            text-align: left;
            cursor: pointer;
            transition: 0.3s;
            font-weight: normal;
            border-radius: 25px 0px 0px 25px;
            margin-top: 2px;
            margin-bottom: 2px;
            margin-right: 0px; 
        }
        
        .tab button:hover {
            font-weight: bold;
            background-color: inherit;
            border-left: 1px solid #a3cef1;
            border-right: 0px;
            border-top: 1px solid #a3cef1; 
            border-bottom: 1px solid #a3cef1; 

        }
        
        .tab button.active {
            font-weight: bold;
            color: #a3cef1; 
            background-color: #121b22;
        }

        .tab i {
            font-size: 13px;
            margin-right: 6px;
        }

        #campos-escondidos {
            display: none;
        }
        
        td {
            color: #94a0a8;
        }

    </style>

</head>

<body class="body">
    <div class="tela">
        <div class="divtitulo">
            <h1 class="tituloh1">Easy<i style="color: white">Cookies</i></h1>
        </div>
        <div>

            <div class="tab">
                <div class="tabtitles">- <span>PRESELL</span></div>

                <button type="button" class="tablinks" onclick="openTab(event, 'tabconfiguracoes')" id="defaultOpen">
                    <i class="fa-solid fa-gear" alt="Configurações"></i>
                    <span>Configurações</span>
                </button>
                <button type="button" class="tablinks" onclick="openTab(event, 'tabpoliticas')">
                    <i class="fa-solid fa-file-lines"></i>
                    <span>Políticas / Termos / SEO</span>
                </button>
                <button type="button" class="tablinks" onclick="openTab(event, 'tabimagens')">
                    <i class="fa-solid fa-file-lines"></i>
                    <span>Imagens</span>
                </button>
                <button type="button" class="tablinks" onclick="openTab(event, 'tabtaggoogle')">
                    <i class="fa-solid fa-file-lines"></i>
                    <span>Tag Google e Rastreamento</span>
                </button>
                <button type="button" class="tablinks" onclick="openTab(event, 'tabgerarpresell')">
                    <i class="fa-solid fa-file-lines"></i>
                    <span>Gerar a Presell</span>
                </button>
            </div>

            <div id="tabconfiguracoes" class="tabcontent">
                <h1>Configurações</h1>

                <label for="mytitulo">Título da Página</label><br>
                <input type="text" id="mytitulo" name="mytitulo" maxlength="255" autofocus placeholder="Digite o título da página...">
            
                <label for="mymetadescricao">Meta Descrição (campo oculto)</label><br>
                <input type="text" id="mymetadescricao" name="mymetadescricao" maxlength="255">
            
                <label for="mylinkafiliado">Link de Afiliado do Produto (obrigatório)</label><br>
                <input type="text" id="mylinkafiliado" name="mylinkafiliado" maxlength="255" placeholder="Cole aqui o link de afiliado..." size="100">
                <table>
                    <tr>
                        <td><label for="mypais">Escolha o país</label></td>
                        <td><label for="myidioma">Escolha o idioma</label></td>
                    </tr>
                        <td>
                            <div class="custom-select">
                                <select id="mypais" name="mypais">
                                    {$paises}
                                </select>
                            </div>
                        </td>
                        <td>
                            <div class="custom-select">
                                <select id="myidioma" name="myidioma">
					                <option value="">Selecione o idioma</option>
                                </select>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                        </td>
                        <td>
                            <input type="checkbox" id="mypastaidioma" name="mypastaidioma" value="" {$criar_pasta_idioma}>
                            <label for="mypastaidioma">Criar a pasta de idioma abaixo da pasta de país</label><br><br>
                        </td>
                    </tr>
                        <td><label for="c-picker-botao1">Cor do botão esquerdo</label></td>
                        <td><label for="c-picker-botao2">Cor do botão direito</label></td>
                   <tr>
                        <td><input type="color" id="c-picker-botao1" value="{$corbotaoesquerdo}"></td>
                        <td><input type="color" id="c-picker-botao2" value="{$corbotaodireito}"></td>
                    </tr>
                    <tr>
                        <td><label for="mybordabotao1">Borda do botão esquerdo</label></td>
                        <td><label for="mybordabotao2">Borda do botão direito</label></td>
                    </tr>
                    <tr>
                        <td>
                            <div class="custom-select">
                                <select id="mybordabotao1" name="mybordabotao1">
                                    <option value="">Sem borda</option>
                                    <option value="border: 1px solid black;">1px</option>
                                    <option value="border: 2px solid black;">2px</option>
                                    <option value="border: 3px solid black;">3px</option>
                                </select>
                            </div>
                        </td>
                        <td>
                            <div class="custom-select">
                                <select id="mybordabotao2" name="mybordabotao2">
                                    <option value="">Sem borda</option>
                                    <option value="border: 1px solid black;">1px</option>
                                    <option value="border: 2px solid black;">2px</option>
                                    <option value="border: 3px solid black;">3px</option>
                                </select>
                            </div>
                        </td>
                    </tr>


                    <tr>
                        <td><label for="mycortextobotao1">Cor do texto do botão esquerdo</label></td>
                        <td><label for="mycortextobotao2">Cor do texto do botão direito</label></td>
                    </tr>
                    <tr>
                        <td>
                            <div class="custom-select">
                                <select id="mycortextobotao1" name="mycortextobotao1">
                                    <option value="white">Branco</option>
                                    <option value="black">Preto</option>
                                </select>
                            </div>
                        </td>
                        <td>
                            <div class="custom-select">
                                <select id="mycortextobotao2" name="mycortextobotao2">
                                    <option value="white">Branco</option>
                                    <option value="black">Preto</option>
                                </select>
                            </div>
                        </td>
                    </tr>


                </table>
            </div>
            
            <div id="tabpoliticas" class="tabcontent">
                <h1>Políticas / Termos / SEO</h1>

                <input type="checkbox" id="mypolitica" name="mypolitica" value="" {$criar_politica}>
                <label for="mypolitica">Criar link para Política de Privacidade</label><br><br>

                <input type="checkbox" id="mytermos" name="mytermos" value="" {$criar_termos}>
                <label for="mypastaidioma">Criar link para Termos de Uso</label><br><br>

                <label for="myseo">SEO</label><br>
                <textarea id="myseo" name="myseo" rows="9" cols="90"></textarea><br><br>
            </div>

            <div id="tabimagens" class="tabcontent">
                <h1>Imagens</h1>

                <label for="myfavicon">Nome do arquivo favicon</label><br>
                <input type="text" id="myfavicon" name="myfavicon" maxlength="50" size="50" value="{$favicon}">
            
                <label for="mydesktopimage">Nome do arquivo de imagem para o desktop</label><br>
                <input type="text" id="mydesktopimage" name="mydesktopimage" maxlength="50" size="50" value="{$imagemdesktop}">
            
                <label for="mytabletimage">Nome do arquivo de imagem para o tablet</label><br>
                <input type="text" id="mytabletimage" name="mytabletimage" maxlength="50" size="50" value="{$imagemtablet}">
            
                <label for="mymobileimage">Nome do arquivo de imagem para o mobile</label><br>
                <input type="text" id="mymobileimage" name="mymobileimage" maxlength="50" size="50" value="{$imagemmobile}">
            
            </div>

            <div id="tabtaggoogle" class="tabcontent">
                <h1>Tag do Google e Rastremento</h1>
                <label for="mytaggoogle">Tag do Google</label><br>
                <textarea id="mytaggoogle" name="mytaggoogle" rows="9" cols="90"></textarea><br><br>

                <label for="myrastreamento">Código de Rastreamento</label><br>
                <textarea id="myrastreamento" name="myrastreamento" rows="9" cols="90">{$scriptrastreamento}</textarea><br><br>
            </div>
            <div id="tabgerarpresell" class="tabcontent">
                <h1>Gerar a Presell</h1>
                <div id="configuracoes">
                    <br>
                    <p style="color: white;">Confira suas configurações! Estando tudo certo é só clicar no botão para gerar a página de cookies.</p>
                    <br>
                    <table>
                        <tr>
                            <th style="color: white;">Configuração</th>
                            <th style="color: white;">Valor</th>
                        </tr>
                        <tr>
                            <td style="text-align: right;">Título da página:</td>
                            <td id="td-titulo-pagina"></td>
                        </tr>
                        <tr>
                            <td style="text-align: right;">Metadescrição:</td>
                            <td id="td-meta-descricao"></td>
                        </tr>
                        <tr>
                            <td style="text-align: right;">Link de Afiliado:</td>
                            <td id="td-link-afiliado"></td>
                        </tr>
                        <tr>
                            <td style="text-align: right;">País:</td>
                            <td id="td-pais"></td>
                        </tr>
                        <tr>
                            <td style="text-align: right;">Idioma:</td>
                            <td id="td-idioma_lang"></td>
                        </tr>
                        <tr>
                            <td style="text-align: right;">Criar pasta para o idioma:</td>
                            <td id="td-pasta-idioma"></td>
                        </tr>
                        <tr>
                            <td style="text-align: right;">SEO:</td>
                            <td id="td-seo"></td>
                        </tr>
                        <tr>
                            <td style="text-align: right;">Política de Privacidade:</td>
                            <td id="td-politica"></td>
                        </tr>
                        <tr>
                            <td style="text-align: right;">Termos de Uso:</td>
                            <td id="td-termos"></td>
                        </tr>
                        <tr>
                            <td style="text-align: right;">Arquivo favicon:</td>
                            <td id="td-arquivo-favicon"></td>
                        </tr>
                        <tr>
                            <td style="text-align: right;">Imagem para o desktop:</td>
                            <td id="td-imagem-desktop"></td>
                        </tr>
                        <tr>
                            <td style="text-align: right;">Imagem para o tablet:</td>
                            <td id="td-imagem-tablet"></td>
                        </tr>
                        <tr>
                            <td style="text-align: right;">Imagem para o mobile:</td>
                            <td id="td-imagem-mobile"></td>
                        </tr>
                        <tr>
                            <td style="text-align: right;">Tag do Google:</td>
                            <td id="td-tag-google"></td>
                        </tr>
                        <tr>
                            <td style="text-align: right;">Rastreador:</td>
                            <td id="td-rastreador"></td>
                        </tr>
                        <tr>
                            <td style="text-align: right;">Borda Botão Esquerdo:</td>
                            <td id="td-bordabotao1"></td>
                        </tr>
                        <tr>
                            <td style="text-align: right;">Borda Botão Direito:</td>
                            <td id="td-bordabotao2"></td>
                        </tr>
                        <tr>
                            <td style="text-align: right;">Cor do Texto do Botão Esquerdo:</td>
                            <td id="td-cortextobotao1"></td>
                        </tr>
                        <tr>
                            <td style="text-align: right;">Cor do Texto do Botão Direito:</td>
                            <td id="td-cortextobotao2"></td>
                        </tr>

                    </table>
                </div>
                <form id="formPresell" name="formPresell" action="gerarpresell.php" method="post">
                    <div id="campos-escondidos">
                        <input type="text" id="titulo"           name="titulo"           value="">
                        <input type="text" id="metadescricao"    name="metadescricao"    value="">
                        <input type="text" id="linkafiliado"     name="linkafiliado"     value="">
                        <input type="text" id="pais"             name="pais"             value="">
                        <input type="text" id="idioma"           name="idioma"           value="">
                        <input type="text" id="pastaidioma"      name="pastaidioma"      value="">
                        <input type="text" id="corbotaoesquerdo" name="corbotaoesquerdo" value="">
                        <input type="text" id="corbotaodireito"  name="corbotaodireito"  value="">
                        <input type="text" id="seo"              name="seo"              value="">
                        <input type="text" id="favicon"          name="favicon"          value="">
                        <input type="text" id="arquivodesktop"   name="arquivodesktop"   value="">
                        <input type="text" id="arquivotablet"    name="arquivotablet"    value="">
                        <input type="text" id="arquivomobile"    name="arquivomobile"    value="">
                        <input type="text" id="taggoogle"        name="taggoogle"        value="">
                        <input type="text" id="rastreamento"     name="rastreamento"     value="">
                        <input type="text" id="bordabotao1"      name="bordabotao1"      value="">
                        <input type="text" id="bordabotao2"      name="bordabotao2"      value="">
                        <input type="text" id="politica"         name="mypolitica"       value="">
                        <input type="text" id="termos"           name="mytermos"         value="">
                        <input type="text" id="cortextobota1"    name="mycortextobota1"  value="">
                        <input type="text" id="cortextobota2"    name="mycortextobota2"  value="">

                    </div>
                    <br>
                    <br>
                    <input id="botao-gerar" type="submit" value="Gerar Presell">
                </form>

            </div>
        </div>
    </div>

    <script>    
 
{$idiomas}

document.getElementById("mypais").addEventListener("change", function () {
  const langSelect = document.getElementById("myidioma");
  langSelect.innerHTML = '<option value="">Selecione o idioma</option>';

  const selected = this.value;
  if (!selected || !languagesByCountry[selected]) return;

  const langs = languagesByCountry[selected];

  for (const code in langs) {
    const opt = document.createElement("option");
    opt.value = code;
    opt.textContent = langs[code];
    langSelect.appendChild(opt);
  }
});


        function atualizaTabela() {
            document.getElementById("td-titulo-pagina").innerHTML   = document.getElementById("mytitulo").value;
            document.getElementById("td-meta-descricao").innerHTML  = document.getElementById("mymetadescricao").value;
            document.getElementById("td-link-afiliado").innerHTML   = document.getElementById("mylinkafiliado").value;
            document.getElementById("td-pais").innerHTML            = document.getElementById("mypais").value;
            document.getElementById("td-idioma_lang").innerHTML     = document.getElementById("myidioma").value;
            if (document.getElementById("mypastaidioma").checked) {
                document.getElementById("pastaidioma").value = "Sim";
                document.getElementById("td-pasta-idioma").innerHTML = "Sim";
            } else {
                document.getElementById("pastaidioma").value = "Não";
                document.getElementById("td-pasta-idioma").innerHTML = "Não";
            }
            
            if (document.getElementById("mypolitica").checked) {
                document.getElementById("politica").value = "Sim";
                document.getElementById("td-politica").innerHTML = "Sim";
            } else {
                document.getElementById("politica").value = "Não";
                document.getElementById("td-politica").innerHTML = "Não";
            }
            if (document.getElementById("mytermos").checked) {
                document.getElementById("termos").value = "Sim";
                document.getElementById("td-termos").innerHTML = "Sim";
            } else {
                document.getElementById("termos").value = "Não";
                document.getElementById("td-termos").innerHTML = "Não";
            }

            document.getElementById("td-arquivo-favicon").innerHTML = document.getElementById("myfavicon").value;
            document.getElementById("td-imagem-desktop").innerHTML  = document.getElementById("mydesktopimage").value;
            document.getElementById("td-imagem-tablet").innerHTML  = document.getElementById("mytabletimage").value;
            document.getElementById("td-imagem-mobile").innerHTML   = document.getElementById("mymobileimage").value;
            if (document.getElementById("mytaggoogle").value.trim()=="") {
                document.getElementById("td-tag-google").innerHTML   = "ausente";
            } else {
                document.getElementById("td-tag-google").innerHTML   = "presente";
            }
            if (document.getElementById("myrastreamento").value.trim()=="") {
                document.getElementById("td-rastreador").innerHTML   = "ausente";
            } else {
                document.getElementById("td-rastreador").innerHTML   = "presente";
            }
            if (document.getElementById("myseo").value.trim()=="") {
                document.getElementById("td-seo").innerHTML   = "ausente";
            } else {
                document.getElementById("td-seo").innerHTML   = "presente";
            }
            document.getElementById("td-bordabotao1").innerHTML        = document.getElementById("mybordabotao1").value;
            document.getElementById("td-bordabotao2").innerHTML        = document.getElementById("mybordabotao2").value;
            document.getElementById("td-cortextobotao1").innerHTML     = document.getElementById("mycortextobotao1").value;
            document.getElementById("td-cortextobotao2").innerHTML     = document.getElementById("mycortextobotao2").value;
            
            document.getElementById("titulo").innerHTML             = document.getElementById("mytitulo").value;
            document.getElementById("metadescricao").innerHTML      = document.getElementById("mymetadescricao").value;
            document.getElementById("linkafiliado").innerHTML       = document.getElementById("mylinkafiliado").value;
            document.getElementById("pais").innerHTML               = document.getElementById("mypais").value;
            document.getElementById("seo").innerHTML                = document.getElementById("myseo").value;
            document.getElementById("idioma").innerHTML             = document.getElementById("myidioma").value;
            document.getElementById("corbotaoesquerdo").innerHTML   = document.getElementById("c-picker-botao1").value;
            document.getElementById("corbotaodireito").innerHTML    = document.getElementById("c-picker-botao2").value;
            document.getElementById("favicon").innerHTML            = document.getElementById("myfavicon").value;
            document.getElementById("arquivodesktop").innerHTML     = document.getElementById("mydesktopimage").value;
            document.getElementById("arquivotablet").innerHTML      = document.getElementById("mytabletimage").value;
            document.getElementById("arquivomobile").innerHTML      = document.getElementById("mymobileimage").value;
            document.getElementById("taggoogle").innerHTML          = document.getElementById("mytaggoogle").value;
            document.getElementById("rastreamento").innerHTML       = document.getElementById("myrastreamento").value;
            document.getElementById("bordabotao1").innerHTML        = document.getElementById("mybordabotao1").value;
            document.getElementById("bordabotao2").innerHTML        = document.getElementById("mybordabotao2").value;
            document.getElementById("cortextobotao1").innerHTML     = document.getElementById("mycortextobotao1").value;
            document.getElementById("cortextobotao2").innerHTML     = document.getElementById("mycortextobotao2").value;
            
        }
        

        function openTab(evt, tabName) {
          evt.preventDefault(); // Previne o comportamento padrão
          
          var tab;
          tab = document.getElementsByClassName("tab");
          
          var i, tabcontent, tablinks;
          tabcontent = document.getElementsByClassName("tabcontent");
          for (i = 0; i < tabcontent.length; i++) {
            tabcontent[i].style.display = "none";
          }
          tablinks = document.getElementsByClassName("tablinks");
          for (i = 0; i < tablinks.length; i++) {
            tablinks[i].className = tablinks[i].className.replace(" active", "");
            
          }
          document.getElementById(tabName).style.display = "block";
          evt.currentTarget.className += " active";
          atualizaTabela();
          document.getElementById("botao-gerar").disabled = (document.getElementById("myidioma").selectedIndex === 0);
        }

        const formGeraPresell = document.getElementById('formPresell');
        
        formGeraPresell.addEventListener('submit', async function (e) {
            e.preventDefault();
            
            const titulo           = document.getElementById("mytitulo").value;
            const metadescricao    = document.getElementById("mymetadescricao").value;
            const linkafiliado     = document.getElementById("mylinkafiliado").value;
            const pais             = document.getElementById("mypais").value;
            const seo              = document.getElementById("myseo").value;
            const idioma           = document.getElementById("myidioma").value;
            const pastaidioma      = document.getElementById("pastaidioma").value;
            const corbotaoesquerdo = document.getElementById("c-picker-botao1").value;
            const corbotaodireito  = document.getElementById("c-picker-botao2").value;
            const favicon          = document.getElementById("myfavicon").value;
            const arquivodesktop   = document.getElementById("mydesktopimage").value;
            const arquivotablet    = document.getElementById("mytabletimage").value;
            const arquivomobile    = document.getElementById("mymobileimage").value;
            const taggoogle        = document.getElementById("mytaggoogle").value;
            const rastreamento     = document.getElementById("myrastreamento").value;
            const bordabotao1      = document.getElementById("mybordabotao1").value;
            const bordabotao2      = document.getElementById("mybordabotao2").value;
            const politica         = document.getElementById("politica").value;
            const termos           = document.getElementById("termos").value;
            const cortextobotao1   = document.getElementById("mycortextobotao1").value;
            const cortextobotao2   = document.getElementById("mycortextobotao2").value;

            const response = await fetch('gerarpresell.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    titulo, metadescricao, linkafiliado, pais, seo, idioma, pastaidioma,
                    corbotaoesquerdo, corbotaodireito, favicon,
                    arquivodesktop, arquivotablet, arquivomobile, taggoogle, rastreamento, bordabotao1, bordabotao2, politica, termos, cortextobotao1, cortextobotao2
                })
            });
        
            const result = await response.json();
        
            if (result.success) {
                alert("Página criada!");
            } else {
                alert("Erro na criação da página! ");
            }
        });

        document.getElementById("defaultOpen").click();
        
        document.getElementById("mybordabotao1").selectedIndex    = "{$bordabotao1_default}";
        document.getElementById("mybordabotao2").selectedIndex    = "{$bordabotao2_default}";
        document.getElementById("mycortextobotao1").selectedIndex = "{$cortextobotao1_default}";
        document.getElementById("mycortextobotao2").selectedIndex = "{$cortextobotao2_default}";
    </script>    

</body>
</html>
HTML;

echo $pagina;

?>
