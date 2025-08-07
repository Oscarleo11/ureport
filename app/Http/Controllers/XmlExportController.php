<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use App\Models\RawDataImport;

class XmlExportController extends Controller
{
public function export()
{
    ini_set('memory_limit', '1024M'); // si nécessaire

    $data = \App\Models\RawDataImport::take(10)->get(); // ← LIMIT pour test rapide

    $xml = new \SimpleXMLElement('<RawDataImports/>');

    foreach ($data as $item) {
        $record = $xml->addChild('Record');

        foreach ($item->getAttributes() as $key => $value) {
            $safeKey = preg_replace('/[^a-zA-Z0-9_]/', '_', $key);
            $record->addChild($safeKey, htmlspecialchars((string) $value));
        }
    }

    // Affiche dans le navigateur
    return response($xml->asXML(), 200)
        ->header('Content-Type', 'application/xml');
}

}
