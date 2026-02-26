<?php

$html = <<<HTML
<!DOCTYPE html>
<html lang="{$lang}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{$metadescricao}">
    <title>{$titulopagina}</title>
    <link rel="icon" type="image/x-icon" href="{$favicon}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Arial', sans-serif;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }
        #popup-consent {
            position: fixed;
            z-index: 3;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .popup {
            background-color: white;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.8);
            position: relative;
            max-width: 400px;
            width: 90%;
        }
        .popup h1 {
            font-size: 1.4rem;
            color: #333;
            margin-bottom: 15px;
        }
        .popup p {
            margin-bottom: 30px;
            font-size: 1rem;
            line-height: 1.5;
            color: #555;
        }
        #botao-aceita {
            padding: 10px 20px;
            background-color: {$corbotaook}; 
            color: {$cortextobotao1};
            {$bordabotao1}
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            margin: 5px;
            font-weight: bold;
            text-decoration: none;
        }
        #botao-aceita:hover {
            filter: brightness(0.85);
        }
        #botao-nao-aceita {
            background-color: {$corbotaonok};
            padding: 10px 20px;
            color: {$cortextobotao2};
            {$bordabotao2}
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            margin: 5px;
            font-weight: bold;
            text-decoration: none;
        }
        #botao-nao-aceita:hover {
            filter: brightness(0.85);
        }
        .img-class {
            position: absolute;
            left: 0px;
            top: 0px;
            z-index: 1;
            width: 100%;
            height: auto;
        }
{$htmlseocss}
{$htmlpoliticacss}
{$htmltermoscss}
        .image-container {
            filter: blur(3px);
        }
    </style>

{$taggoogle}

{$rastreador}    

</head>
<body>
    
    <div class="image-container">
      <picture>
        <!-- Imagem para dispositivos grandes (desktop) -->
        <source srcset="{$imagemdesktop}" media="(min-width: 1025px)">
        <!-- Imagem para dispositivos médios (tablet) -->
        <source srcset="{$imagemtablet}" media="(min-width: 768px) and (max-width: 1024px)">
        <!-- Imagem para dispositivos pequenos (celular) -->
        <source srcset="{$imagemmobile}" media="(max-width: 767px)">
        <!-- Imagem padrão para navegadores que não suportam <source> -->
        <img class="img-class" src="{$imagemdesktop}" alt="{$titulopagina}" fetchpriority="high">
      </picture>
    </div>

    <div id="popup-consent">
        <div class="popup">
            <h1 id="titulo-popup">{$titulopopup}</h1>
            
            <p id="texto-popup">{$textopopup}</p>
            <a id="botao-aceita" href="{$linkafiliado}">{$botaook}</a>
            <a id="botao-nao-aceita" href="{$linkafiliado}">{$botaonok}</a>
            <br>
            <br>

            {$htmlpolitica}
            
            {$htmltermos}
            
            {$htmlseo}


        </div>
    </div>

{$htmlpoliticajs}
{$htmltermosjs}
{$htmlseojs}

</body>
</html>
HTML;
