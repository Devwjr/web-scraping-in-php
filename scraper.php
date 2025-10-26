
<?php
require_once 'vendor/autoload.php';

use GuzzleHttp\Client;

echo " Iniciando web scraping...\n";

$client = new Client([
  'timeout' => 30,
  'headers' => [
    'User-Agent' => 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36'
  ]
]);

try {

  $response = $client->get('https://httpbin.org/html');
  $html = $response->getBody()->getContents();

  echo "Página acessada com sucesso!\n";

  preg_match_all('/<h1>(.*?)<\/h1>/', $html, $matches);

  if (!empty($matches[1])) {
    echo " Títulos encontrados:\n";
    foreach ($matches[1] as $title) {
      echo " - " . strip_tags($title) . "\n";
    }
  } else {
    echo " Conteúdo da página:\n";
    echo substr(strip_tags($html), 0, 200) . "...\n";
  }
} catch (Exception $e) {
  echo "Erro: " . $e->getMessage() . "\n";
}

echo "Scraping concluído!\n";
