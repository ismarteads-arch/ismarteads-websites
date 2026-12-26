<?php
/** Agent-readiness: robots.txt, llms.txt, Markdown homepage, JSON-LD, MCP server + card. */

const MCP_VERSION = '1.0.0';
const MCP_PROTOCOLS = ['2025-06-18', '2025-03-26', '2024-11-05'];

function agent_robots(): never {
    header('Content-Type: text/plain; charset=utf-8');
    echo "User-agent: *\nContent-Signal: search=yes, ai-input=yes, ai-train=no\n"
        . "Disallow: /admin\nDisallow: /api/\nDisallow: /checkout/\nDisallow: /order/\nDisallow: /certificate/\nDisallow: /thank-you\n\n"
        . 'Sitemap: ' . url('/sitemap.xml') . "\n";
    exit;
}

// ---------- Markdown ----------
function md_line($s): string { return trim(preg_replace('/\s+/', ' ', strip_tags((string)$s))); }

function md_services(): string {
    $o = "## Services\n\n";
    foreach (active('services') as $s) $o .= '- [' . md_line($s['title']) . '](' . url('/services/' . $s['slug']) . '): ' . md_line($s['short']) . "\n";
    return $o;
}
function md_packages(): string {
    $o = "## Pricing (per month)\n\n";
    foreach (active('packages') as $p) {
        $o .= '### ' . md_line($p['name']) . ' - ' . md_line($p['price']) . "\n" . md_line($p['blurb']) . "\n";
        foreach (lines($p['features']) as $f) $o .= '- ' . md_line($f) . "\n";
        $o .= "\n";
    }
    return $o;
}
function md_contact(): string {
    return "## Contact\n\n- Phone: " . setting('phone') . "\n- Email: " . setting('email') . "\n- Address: " . md_line(setting('address'))
        . "\n- Web: " . url('/contact') . "\n";
}
function md_head(): string {
    return '# ' . md_line(setting('site_name')) . "\n\n> " . md_line(setting('meta_desc')) . "\n\n";
}
function md_home(): string { return md_head() . md_services() . "\n" . md_packages() . md_contact(); }

function agent_llms(): never {
    header('Content-Type: text/plain; charset=utf-8');
    $o = md_head() . md_services() . "\n## Pages\n\n";
    foreach (['About' => '/about', 'Courses' => '/courses', 'Products' => '/products', 'Blog' => '/blog', 'FAQs' => '/faqs', 'Careers' => '/careers', 'Contact' => '/contact'] as $t => $p)
        $o .= "- [$t](" . url($p) . ")\n";
    echo $o . "\n## Machine-readable\n\n- [Homepage as Markdown](" . url('/') . "?format=md)\n- [MCP server card](" . url('/.well-known/mcp/server-card.json') . ")\n\n" . md_contact();
    exit;
}

function wants_markdown(): bool {
    if (($_GET['format'] ?? '') === 'md') return true;
    foreach (explode(',', strtolower((string)($_SERVER['HTTP_ACCEPT'] ?? ''))) as $part) {
        if (trim(explode(';', $part)[0]) !== 'text/markdown') continue;
        return !preg_match('/;\s*q=0(\.0*)?\s*(;|$)/', $part);
    }
    return false;
}

// ---------- Structured data ----------
function home_schema(): array {
    $id = url('/') . '#organization';
    $org = ['@type' => 'LocalBusiness', '@id' => $id, 'description' => setting('meta_desc'), 'areaServed' => 'IN'] + org_schema();
    $packages = active('packages');
    if ($packages) $org['hasOfferCatalog'] = ['@type' => 'OfferCatalog', 'name' => 'Marketing packages',
        'itemListElement' => array_map(fn($p) => ['@type' => 'Offer', 'name' => $p['name'], 'description' => $p['blurb']], $packages)];
    $out = [$org, ['@context' => 'https://schema.org', '@type' => 'WebSite', '@id' => url('/') . '#website', 'url' => url('/'), 'name' => setting('site_name'), 'publisher' => ['@id' => $id]]];
    foreach (active('services') as $s)
        $out[] = ['@context' => 'https://schema.org', '@type' => 'Service', 'name' => $s['title'], 'description' => $s['short'],
            'url' => url('/services/' . $s['slug']), 'provider' => ['@id' => $id]];
    return $out;
}

function agent_home(): never {
    header('Link: <' . url('/llms.txt') . '>; rel="describedby"; type="text/plain", <' . url('/') . '?format=md>; rel="alternate"; type="text/markdown"');
    header('Vary: Accept');
    if (wants_markdown()) {
        header('Content-Type: text/markdown; charset=utf-8');
        header('Cache-Control: no-store');
        echo md_home();
        exit;
    }
    page('home', [
        'services' => active('services'), 'packages' => active('packages'), 'portfolio' => active('portfolio'), 'clients' => active('clients'),
        'tools' => active('tools'), 'testimonials' => active('testimonials'),
    ], ['title' => setting('site_name') . ' | ' . setting('tagline'), 'desc' => setting('meta_desc'), 'schema' => home_schema()]);
}

// ---------- MCP (read-only, stateless Streamable HTTP) ----------
function mcp_tools(): array {
    $none = ['type' => 'object', 'properties' => new stdClass()];
    $hint = ['readOnlyHint' => true];
    return [
        ['name' => 'list_services', 'description' => 'List iSmart eAds marketing services with links.', 'inputSchema' => $none, 'annotations' => $hint],
        ['name' => 'list_packages', 'description' => 'List monthly marketing packages and prices.', 'inputSchema' => $none, 'annotations' => $hint],
        ['name' => 'get_contact', 'description' => 'Get phone, email, address and contact page.', 'inputSchema' => $none, 'annotations' => $hint],
    ];
}

function agent_server_card(): never {
    header('Access-Control-Allow-Origin: *');
    header('Cache-Control: public, max-age=3600');
    json_out([
        '$schema' => 'https://static.modelcontextprotocol.io/schemas/mcp-server-card/v1.json',
        'version' => MCP_VERSION, 'protocolVersion' => MCP_PROTOCOLS[0],
        'name' => 'ismarteads', 'description' => 'Read-only information about iSmart eAds services, packages and contact details.',
        'serverInfo' => ['name' => 'ismarteads', 'title' => 'iSmart eAds', 'version' => MCP_VERSION],
        'endpoint' => url('/mcp'),
        'transport' => ['type' => 'streamable-http', 'endpoint' => '/mcp'],
        'capabilities' => ['tools' => new stdClass()],
    ]);
}

function agent_mcp(): never {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Headers: Content-Type, Accept, Mcp-Protocol-Version');
    header('Access-Control-Allow-Methods: POST, OPTIONS');
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if ($method === 'OPTIONS') { http_response_code(204); exit; }
    if ($method !== 'POST') { header('Allow: POST, OPTIONS'); http_response_code(405); exit; }

    $req = json_decode((string)file_get_contents('php://input', false, null, 0, 65536), true);
    if (!is_array($req) || !is_string($req['method'] ?? null))
        json_out(['jsonrpc' => '2.0', 'id' => null, 'error' => ['code' => -32600, 'message' => 'Invalid request']], 400);
    if (!array_key_exists('id', $req)) { http_response_code(202); exit; } // notification

    $p = is_array($req['params'] ?? null) ? $req['params'] : [];
    $result = match ($req['method']) {
        'initialize' => ['protocolVersion' => in_array($p['protocolVersion'] ?? '', MCP_PROTOCOLS, true) ? $p['protocolVersion'] : MCP_PROTOCOLS[0],
            'capabilities' => ['tools' => new stdClass()], 'serverInfo' => ['name' => 'ismarteads', 'version' => MCP_VERSION]],
        'ping' => new stdClass(),
        'tools/list' => ['tools' => mcp_tools()],
        'tools/call' => match ($p['name'] ?? '') {
            'list_services' => ['content' => [['type' => 'text', 'text' => md_services()]]],
            'list_packages' => ['content' => [['type' => 'text', 'text' => md_packages()]]],
            'get_contact' => ['content' => [['type' => 'text', 'text' => md_contact()]]],
            default => null,
        },
        default => false,
    };
    if ($result === false) json_out(['jsonrpc' => '2.0', 'id' => $req['id'], 'error' => ['code' => -32601, 'message' => 'Method not found']]);
    if ($result === null) json_out(['jsonrpc' => '2.0', 'id' => $req['id'], 'error' => ['code' => -32602, 'message' => 'Unknown tool']]);
    json_out(['jsonrpc' => '2.0', 'id' => $req['id'], 'result' => $result]);
}
