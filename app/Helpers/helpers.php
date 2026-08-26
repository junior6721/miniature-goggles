<?php

if (! function_exists('montant_en_lettres')) {
    function montant_en_lettres(float $montant): string
    {
        $unites = ['', 'un', 'deux', 'trois', 'quatre', 'cinq', 'six', 'sept', 'huit', 'neuf', 'dix', 'onze', 'douze', 'treize', 'quatorze', 'quinze', 'seize', 'dix-sept', 'dix-huit', 'dix-neuf'];
        $dizaines = ['', 'dix', 'vingt', 'trente', 'quarante', 'cinquante', 'soixante', 'soixante-dix', 'quatre-vingts', 'quatre-vingt-dix'];
        $milliers = ['', 'mille', 'deux mille', 'trois mille', 'quatre mille', 'cinq mille', 'six mille', 'sept mille', 'huit mille', 'neuf mille'];

        $entier = (int) $montant;
        $parties = explode('.', number_format($montant, 2, '.', ''));
        $decimales = $parties[1] ?? '00';

        if ($entier === 0) {
            $resultat = 'zéro';
        } else {
            $resultat = '';

            // Milliers
            $m = intdiv($entier, 1000);
            if ($m > 0) {
                $resultat .= $milliers[$m] . ' ';
                $entier %= 1000;
            }

            // Centaines
            $c = intdiv($entier, 100);
            if ($c > 0) {
                if ($c === 1) {
                    $resultat .= 'cent ';
                } else {
                    $resultat .= $unites[$c] . ' cents ';
                }
                $entier %= 100;
            }

            // Dizaines et unités
            if ($entier > 0) {
                if ($entier < 20) {
                    $resultat .= $unites[$entier];
                } else {
                    $d = intdiv($entier, 10);
                    $u = $entier % 10;

                    if ($d === 7 || $d === 9) {
                        // soixante-dix, quatre-vingt-dix
                        $resultat .= $dizaines[$d];
                        if ($u > 0) {
                            $resultat .= '-' . $unites[$u + 10];
                        }
                    } elseif ($d === 8) {
                        $resultat .= $dizaines[$d];
                        if ($u > 0) {
                            $resultat .= '-' . $unites[$u];
                        }
                    } else {
                        $resultat .= $dizaines[$d];
                        if ($u > 0) {
                            $resultat .= '-' . $unites[$u];
                        }
                    }
                }
            }
        }

        // Decimales
        if ($decimales !== '00') {
            $resultat .= ' virgule ' . montant_en_lettres((float) $decimales);
        }

        return trim($resultat);
    }
}
