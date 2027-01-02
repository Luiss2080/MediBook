<?php
declare(strict_types=1);

namespace Tests\Integration;

use MediBook\Http\Faq;
use MediBook\Http\Menu;
use PHPUnit\Framework\TestCase;
use Tests\Support\Sesion;

final class WebPublicaTest extends TestCase
{
    public function testLasPaginasLegalesDelPieExisten(): void
    {
        $_SESSION = [];
        foreach (['/privacidad' => 'Política de privacidad', '/terminos' => 'Términos del servicio', '/cookies' => 'Política de cookies'] as $ruta => $titulo) {
            $r = Sesion::pedir('GET', $ruta);
            $this->assertSame(200, $r->estado, $ruta);
            $this->assertStringContainsString($titulo, $r->cuerpo);
        }
    }

    public function testLaCabeceraTieneGruposConDescripcionYElPieLosEnlazaTodos(): void
    {
        $_SESSION = [];
        $html = Sesion::pedir('GET', '/')->cuerpo;
        foreach (Menu::grupos() as $g) {
            $this->assertNotEmpty($g['items']);
            $this->assertStringContainsString('id="panel-' . $g['id'] . '"', $html);
            foreach ($g['items'] as $it) {
                $this->assertNotSame('', $it['d'], 'Cada ítem del menú lleva descripción');
            }
        }
        foreach (['Privacidad', 'Términos', 'Cookies', 'Enviar por WhatsApp', 'citas@medibook.example', 'Necesito'] as $txt) {
            $this->assertStringContainsString($txt, $html);
        }
    }

    public function testLaWebTraeBuscadorPedidoGuiadoMigasYMapa(): void
    {
        $_SESSION = [];
        $inicio = Sesion::pedir('GET', '/')->cuerpo;
        foreach (['id="paleta-web"', 'data-chat-pedido', 'data-previa', 'id="cookies"', 'google.com/maps', "Bs\u{00A0}250,00 · 40 min"] as $t) {
            $this->assertStringContainsString($t, $inicio);
        }
        $this->assertStringNotContainsString('Migas de pan', $inicio);
    }

    public function testElChatTraeLaListaDePreguntasYPreciosReales(): void
    {
        $ids = array_column(Faq::lista(), 'id');
        $this->assertContains('precios', $ids);
        $this->assertSame(count($ids), count(array_unique($ids)));
        $precios = Faq::lista()[1]['r'];
        $this->assertStringContainsString("Bs\u{00A0}120,00", $precios);
        $this->assertStringContainsString("Bs\u{00A0}250,00", $precios);
        $this->assertStringNotContainsString('N/A', json_encode(Faq::lista()));
    }
}
