<?php
$paises = <<<HTML
<option value="">Selecione o país</option>
<option value="al">Albânia [AL]</option>
<option value="de">Alemanha [DE]</option>
<option value="ad">Andorra [AD]</option>
<option value="ar">Argentina [AR]</option>
<option value="au">Austrália [AU]</option>
<option value="at">Áustria [AT]</option>
<option value="be">Bélgica [BE]</option>
<option value="by">Bielorrússia [BY]</option>
<option value="ba">Bósnia e Herzegovina [BA]</option>
<option value="br">Brasil [BR]</option>
<option value="bg">Bulgária [BG]</option>
<option value="ca">Canadá [CA]</option>
<option value="cy">Chipre [CY]</option>
<option value="hr">Croácia [HR]</option>
<option value="dk">Dinamarca [DK]</option>
<option value="sk">Eslováquia [SK]</option>
<option value="si">Eslovênia [SI]</option>
<option value="es">Espanha [ES]</option>
<option value="us">Estados Unidos [US]</option>
<option value="ee">Estônia [EE]</option>
<option value="fi">Finlândia [FI]</option>
<option value="fr">França [FR]</option>
<option value="gr">Grécia [GR]</option>
<option value="nl">Holanda [NL]</option>
<option value="hu">Hungria [HU]</option>
<option value="ie">Irlanda [IE]</option>
<option value="is">Islândia [IS]</option>
<option value="il">Israel [IL]</option>
<option value="it">Itália [IT]</option>
<option value="lv">Letônia [LV]</option>
<option value="li">Liechtenstein [LI]</option>
<option value="lt">Lituânia [LT]</option>
<option value="lu">Luxemburgo [LU]</option>
<option value="mk">Macedônia do Norte [MK]</option>
<option value="mt">Malta [MT]</option>
<option value="mx">México [MX]</option>
<option value="md">Moldávia [MD]</option>
<option value="mc">Mônaco [MC]</option>
<option value="me">Montenegro [ME]</option>
<option value="no">Noruega [NO]</option>
<option value="nz">Nova Zelândia [NZ]</option>
<option value="pl">Polônia [PL]</option>
<option value="pt">Portugal [PT]</option>
<option value="gb">Reino Unido [GB]</option>
<option value="cz">República Tcheca [CZ]</option>
<option value="ro">Romênia [RO]</option>
<option value="ru">Rússia [RU]</option>
<option value="sm">San Marino [SM]</option>
<option value="rs">Sérvia [RS]</option>
<option value="se">Suécia [SE]</option>
<option value="ch">Suíça [CH]</option>
<option value="ua">Ucrânia [UA] </option>
<option value="va">Vaticano [VA]</option>
HTML;

$idiomas = <<<HTML
const languagesByCountry = {
  // América e Oceania
  "ca": { "en": "Inglês", "fr": "Francês" },
  "us": { "en": "Inglês" },
  "br": { "pt": "Português" },
  "mx": { "es": "Espanhol" },
  "ar": { "es": "Espanhol" },
  "au": { "en": "Inglês" },
  "nz": { "en": "Inglês", "mi": "Maori" },
  "il": { "he": "Hebraico", "ar": "Árabe" },

  // Europa
  "al": { "sq": "Albanês" },
  "ad": { "ca": "Catalão" },
  "at": { "de": "Alemão" },
  "by": { "be": "Bielorrusso", "ru": "Russo" },
  "be": { "nl": "Holandês", "fr": "Francês", "de": "Alemão" },
  "ba": { "bs": "Bósnio", "hr": "Croata", "sr": "Sérvio" },
  "bg": { "bg": "Búlgaro" },
  "hr": { "hr": "Croata" },
  "cy": { "el": "Grego", "tr": "Turco" },
  "cz": { "cs": "Tcheco" },
  "dk": { "da": "Dinamarquês" },
  "ee": { "et": "Estoniano" },
  "fi": { "fi": "Finlandês", "sv": "Sueco" },
  "fr": { "fr": "Francês" },
  "de": { "de": "Alemão" },
  "gr": { "el": "Grego" },
  "hu": { "hu": "Húngaro" },
  "is": { "is": "Islandês" },
  "ie": { "en": "Inglês", "ga": "Irlandês" },
  "it": { "it": "Italiano" },
  "lv": { "lv": "Letão" },
  "li": { "de": "Alemão" },
  "lt": { "lt": "Lituano" },
  "lu": { "lb": "Luxemburguês", "fr": "Francês", "de": "Alemão" },
  "mt": { "mt": "Maltês", "en": "Inglês" },
  "md": { "ro": "Romeno" },
  "mc": { "fr": "Francês" },
  "me": { "sr": "Sérvio" },
  "nl": { "nl": "Holandês" },
  "mk": { "mk": "Macedônio" },
  "no": { "no": "Norueguês" },
  "pl": { "pl": "Polonês" },
  "pt": { "pt": "Português" },
  "ro": { "ro": "Romeno" },
  "ru": { "ru": "Russo" },
  "sm": { "it": "Italiano" },
  "rs": { "sr": "Sérvio" },
  "sk": { "sk": "Eslovaco" },
  "si": { "sl": "Esloveno" },
  "es": { "es": "Espanhol", "ca": "Catalão", "eu": "Basco", "gl": "Galego" },
  "se": { "sv": "Sueco" },
  "ch": { "de": "Alemão", "fr": "Francês", "it": "Italiano", "rm": "Romanche" },
  "ua": { "uk": "Ucraniano" },
  "gb": { "en": "Inglês" },
  "va": { "it": "Italiano", "la": "Latim" }
};
HTML;
