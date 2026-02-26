<?php
require_once 'cookieidiomas.php';

header('Content-Type: application/json');
$data = json_decode(file_get_contents('php://input'), true);

$titulopagina  = $data["titulo"];
$metadescricao = $data["metadescricao"];
$linkafiliado  = $data["linkafiliado"];
$pais          = $data["pais"];
$idioma        = $data["idioma"];
$pastaidioma   = $data["pastaidioma"]=== 'Sim' ? true : false;
$seo           = $data["seo"];
$corbotaook    = $data["corbotaoesquerdo"];
$corbotaonok   = $data["corbotaodireito"];
$favicon       = $data["favicon"];
$imagemdesktop = $data["arquivodesktop"];
$imagemtablet  = $data["arquivotablet"];
$imagemmobile  = $data["arquivomobile"];
$taggoogle     = $data["taggoogle"];
$rastreador    = $data["rastreamento"];
$bordabotao1   = $data["bordabotao1"];
$bordabotao2   = $data["bordabotao2"];
$politica      = $data["politica"]=== 'Sim' ? true : false;
$termos        = $data["termos"]=== 'Sim' ? true : false;

$lang            = $idioma;
$titulopopup     = $TituloPopup[$idioma];
$textopopup      = $TextoPopup[$idioma];

$botaook         = $BotaoOk[$idioma];
$botaonok        = $BotaoNOk[$idioma];
$cortextobotao1  = $data["cortextobotao1"];
$cortextobotao2  = $data["cortextobotao2"];

if ($politica) {
    $privacidade     = $Privacidade[$idioma];
    $linkprivacidade = $LinkPrivacidade[$idioma];
    $htmlpoliticacss = <<<HTML
        #glp-privacy .faq-toggle {
            background:none!important;
            border:0!important;
            padding:0!important;
            margin:0;
            color:#777;
            font-size:13px;
            line-height:1.4;
            cursor:pointer;
            display:inline-flex;
            align-items:center;
            gap:6px;
            text-decoration:none;
        }
        #glp-privacy .faq-toggle:hover,
        #glp-privacy .faq-toggle:focus {
            color:#555;
            text-decoration:none;
            outline:none;
        }
        #glp-privacy .modal-overlay {
            display:none;
            position:fixed;
            top:0;
            left:0;
            width:100%;
            height:100%;
            background:rgba(0,0,0,0.5);
            justify-content:center;
            align-items:center;
            z-index:9999;
        }
        #glp-privacy .modal-content {
            background:#fff;
            border-radius:8px;
            width:90%;
            max-width:700px;
            max-height:80vh;
            overflow-y:scroll; 
            overflow-x:hidden;
            box-shadow:0 4px 15px rgba(0,0,0,0.3);
            position:relative;
            scrollbar-gutter:stable; 
        }
        #glp-privacy .modal-content::-webkit-scrollbar {
            width:10px;
        }
        #glp-privacy .modal-content::-webkit-scrollbar-track {
            background:#f1f1f1;
            border-radius:8px;
        }
        #glp-privacy .modal-content::-webkit-scrollbar-thumb {
            background:#bbb;
            border-radius:8px;
        }
        #glp-privacy .modal-content::-webkit-scrollbar-thumb:hover {
            background:#999;
        }
        #glp-privacy .modal-header {
            position:sticky;
            top:0;
            background:#fff;
            border-bottom:1px solid #eee;
            padding:12px 20px;
            z-index:10;
            display:flex;
            justify-content:flex-start;
        }
        #glp-privacy .modal-close {
            color:#007bff;
            text-decoration:none;
            font-weight:600;
            font-size:14px;
            cursor:pointer;
        }
        #glp-privacy .modal-close:hover {
            text-decoration:underline;
        }
        #glp-privacy .modal-body {
            padding:20px;
        }
        #glp-privacy .faq-content h2 {
            font-size:18px;
            margin:14px 0 6px;
            font-weight:600;
        }
        #glp-privacy .faq-content h3 {
            font-size:16px;
            margin:12px 0 6px;
            font-weight:600;
        }
        #glp-privacy .faq-content p {
            margin:0 0 12px;
            line-height:1.5;
        }
        #glp-privacy .modal-content::after {
            content: "";
            position: sticky;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 30px;
            background: linear-gradient(to top, #fff 70%, transparent);
            pointer-events: none;
            z-index: 5;
        }
HTML;

    $htmlpolitica = <<<HTML
                <div id="glp-privacy">
                    <button class="faq-toggle" type="button">
                        <span class="label">$linkprivacidade</span>
                    </button>
                    <div class="modal-overlay">
                        <div class="modal-content">
                            <div class="modal-header">
                                <a href="#" class="modal-close">X</a>
                            </div>
                            <div class="modal-body">
                                <div class="faq-content">
                                    $privacidade
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
HTML;
    
    $htmlpoliticajs = <<<HTML
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var btn = document.querySelector("#glp-privacy .faq-toggle");
            var modal = document.querySelector("#glp-privacy .modal-overlay");
            var close = document.querySelector("#glp-privacy .modal-close");
            if(btn && modal && close) {
                btn.addEventListener("click", function() {
                    modal.style.display = "flex";
                    document.body.style.overflow = "hidden"; // Evita rolagem da página de fundo
                });
                close.addEventListener("click", function(e) {
                    e.preventDefault();
                    modal.style.display = "none";
                    document.body.style.overflow = "auto";
                });
                modal.addEventListener("click", function(e) {
                    if(e.target === modal) {
                      modal.style.display = "none";
                      document.body.style.overflow = "auto";
                    }
                });
            }
        });
    </script>
HTML;
}

if ($termos) {
    $linktermosuso = $LinkTermosUso[$idioma];
    $termosuso     = $TermosUso[$idioma];
    $htmltermoscss = <<<HTML
        #glp-termos .faq-toggle {
            background:none!important;
            border:0!important;
            padding:0!important;
            margin:0;
            color:#777;
            font-size:13px;
            line-height:1.4;
            cursor:pointer;
            display:inline-flex;
            align-items:center;
            gap:6px;
            text-decoration:none;
        }
        #glp-termos .faq-toggle:hover,
        #glp-termos .faq-toggle:focus {
            color:#555;
            text-decoration:none;
            outline:none;
        }
        #glp-termos .modal-overlay {
            display:none;
            position:fixed;
            top:0;
            left:0;
            width:100%;
            height:100%;
            background:rgba(0,0,0,0.5);
            justify-content:center;
            align-items:center;
            z-index:9999;
        }
        #glp-termos .modal-content {
            background:#fff;
            border-radius:8px;
            width:90%;
            max-width:700px;
            max-height:80vh;
            overflow-y:scroll; 
            overflow-x:hidden;
            box-shadow:0 4px 15px rgba(0,0,0,0.3);
            position:relative;
            scrollbar-gutter:stable;
        }
        #glp-termos .modal-content::-webkit-scrollbar {
            width:10px;
        }
        #glp-termos .modal-content::-webkit-scrollbar-track {
            background:#f1f1f1;
            border-radius:8px;
        }
        #glp-termos .modal-content::-webkit-scrollbar-thumb {
            background:#bbb;
            border-radius:8px;
        }
        #glp-termos .modal-content::-webkit-scrollbar-thumb:hover {
            background:#999;
        }
        #glp-termos .modal-header {
            position:sticky;
            top:0;
            background:#fff;
            border-bottom:1px solid #eee;
            padding:12px 20px;
            z-index:10;
            display:flex;
            justify-content:flex-start;
        }
        #glp-termos .modal-close {
            color:#007bff;
            text-decoration:none;
            font-weight:600;
            font-size:14px;
            cursor:pointer;
        }
        #glp-termos .modal-close:hover {
            text-decoration:underline;
        }
        #glp-termos .modal-body {
            padding:20px;
        }
        #glp-termos .faq-content h2 {
            font-size:18px;
            margin:14px 0 6px;
            font-weight:600;
        }
        #glp-termos .faq-content h3 {
            font-size:16px;
            margin:12px 0 6px;
            font-weight:600;
        }
        #glp-termos .faq-content p {
            margin:0 0 12px;
            line-height:1.5;
        }
        #glp-termos .modal-content::after {
            content: "";
            position: sticky;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 30px;
            background: linear-gradient(to top, #fff 70%, transparent);
            pointer-events: none;
            z-index: 5;
        }
HTML;

    $htmltermos    = <<<HTML
            <div id="glp-termos">
                <button class="faq-toggle" type="button">
                    <span class="label">$linktermosuso</span>
                </button>
                <div class="modal-overlay">
                    <div class="modal-content">
                        <div class="modal-header">
                            <a href="#" class="modal-close">X</a>
                        </div>
                        <div class="modal-body">
                            <div class="faq-content">
                                $termosuso
                            </div>
                        </div>
                    </div>
                </div>
            </div>
HTML;

    $htmltermosjs = <<<HTML
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var btn = document.querySelector("#glp-termos .faq-toggle");
            var modal = document.querySelector("#glp-termos .modal-overlay");
            var close = document.querySelector("#glp-termos .modal-close");
            if(btn && modal && close) {
                btn.addEventListener("click", function() {
                    modal.style.display = "flex";
                    document.body.style.overflow = "hidden"; // Evita rolagem da página de fundo
                });
                close.addEventListener("click", function(e) {
                    e.preventDefault();
                    modal.style.display = "none";
                    document.body.style.overflow = "auto";
                });
                modal.addEventListener("click", function(e) {
                    if(e.target === modal) {
                      modal.style.display = "none";
                      document.body.style.overflow = "auto";
                    }
                });
            }
        });
    </script>
HTML;
}

if ($seo!="") {

    $linkseo    = $LinkSEO[$idioma];
    $htmlseocss = <<<HTML
        #glp-faq .faq-toggle {
            background:none!important;
            border:0!important;
            padding:0!important;
            margin:0;
            color:#777;
            font-size:13px;
            line-height:1.4;
            cursor:pointer;
            display:inline-flex;
            align-items:center;
            gap:6px;
            text-decoration:none;
        }
        #glp-faq .faq-toggle:hover,
        #glp-faq .faq-toggle:focus {
            color:#555;
            text-decoration:none;
            outline:none;
        }
        #glp-faq .modal-overlay {
            display:none;
            position:fixed;
            top:0;
            left:0;
            width:100%;
            height:100%;
            background:rgba(0,0,0,0.5);
            justify-content:center;
            align-items:center;
            z-index:9999;
        }
        #glp-faq .modal-content {
            background:#fff;
            border-radius:8px;
            width:90%;
            max-width:700px;
            max-height:80vh;
            overflow-y:scroll; 
            overflow-x:hidden;
            box-shadow:0 4px 15px rgba(0,0,0,0.3);
            position:relative;
            scrollbar-gutter:stable; 
        }
        #glp-faq .modal-content::-webkit-scrollbar {
            width:10px;
        }
        #glp-faq .modal-content::-webkit-scrollbar-track {
            background:#f1f1f1;
            border-radius:8px;
        }
        #glp-faq .modal-content::-webkit-scrollbar-thumb {
            background:#bbb;
            border-radius:8px;
        }
        #glp-faq .modal-content::-webkit-scrollbar-thumb:hover {
            background:#999;
        }
        #glp-faq .modal-header {
            position:sticky;
            top:0;
            background:#fff;
            border-bottom:1px solid #eee;
            padding:12px 20px;
            z-index:10;
            display:flex;
            justify-content:flex-start;
        }
        #glp-faq .modal-close {
            color:#007bff;
            text-decoration:none;
            font-weight:600;
            font-size:14px;
            cursor:pointer;
        }
        #glp-faq .modal-close:hover {
            text-decoration:underline;
        }
        #glp-faq .modal-body {
            padding:20px;
        }
        #glp-faq .faq-content h2 {
            font-size:18px;
            margin:14px 0 6px;
            font-weight:600;
        }
        #glp-faq .faq-content h3 {
            font-size:16px;
            margin:12px 0 6px;
            font-weight:600;
        }
        #glp-faq .faq-content p {
            margin:0 0 12px;
            line-height:1.5;
        }
        #glp-faq .modal-content::after {
            content: "";
            position: sticky;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 30px;
            background: linear-gradient(to top, #fff 70%, transparent);
            pointer-events: none;
            z-index: 5;
        }
HTML;

    $htmlseo = <<<HTML
            <div id="glp-faq">
                <button class="faq-toggle" type="button">
                    <span class="label">$linkseo</span>
                </button>
                <div class="modal-overlay">
                    <div class="modal-content">
                        <div class="modal-header">
                            <a href="#" class="modal-close">X</a>
                        </div>
                        <div class="modal-body">
                            <div class="faq-content">
                                $seo
                            </div>
                        </div>
                    </div>
                </div>
            </div>
HTML;

    $htmlseojs = <<<HTML
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var btn = document.querySelector("#glp-faq .faq-toggle");
            var modal = document.querySelector("#glp-faq .modal-overlay");
            var close = document.querySelector("#glp-faq .modal-close");
            if(btn && modal && close) {
                btn.addEventListener("click", function() {
                    modal.style.display = "flex";
                    document.body.style.overflow = "hidden"; // Evita rolagem da página de fundo
                });
                close.addEventListener("click", function(e) {
                    e.preventDefault();
                    modal.style.display = "none";
                    document.body.style.overflow = "auto";
                });
                modal.addEventListener("click", function(e) {
                    if(e.target === modal) {
                      modal.style.display = "none";
                      document.body.style.overflow = "auto";
                    }
                });
            }
        });
    </script>
HTML;
}

require_once 'popup.php';

mkdir($pais);
if (!$pastaidioma) {
    file_put_contents("$pais/index.html", $html);
} else {
    mkdir("$pais/$idioma");
    file_put_contents("$pais/$idioma/index.html", $html);
}

//file_put_contents("gerarpresell.log", "passo 6. pastaidioma=$pastaidioma\n", FILE_APPEND);

header('Content-Type: application/json');
echo json_encode(['success' => true]);

?>