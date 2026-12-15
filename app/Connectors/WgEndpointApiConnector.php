<?php

namespace App\Connectors;

use Illuminate\Support\Facades\Log;

use App\Helpers\WgEndpointApiHelper;
use App\Models\Server;
use Http;

class WgEndpointApiConnector
{
	/**
	 * Push a Wireguard server configuration to all configured endpoints
	 * @param Server $server Wireguard server to push as updated configuration to the endpoints
	 * @return void
	 */
	public static function pushToEndpoints(Server $server): void
	{
		if (!config('wireguard.wg_endpoint_api.push_enabled')) {
			return;
		}

		$configuration = WgEndpointApiHelper::serverToArray($server);

		foreach (config('wireguard.wg_endpoint_api.hosts') as $endpoint) {
			try {
				Http::withHeader('X-API-Key', $endpoint['api_key'])
					->connectTimeout(2)
					->timeout(2)
					->post("{$endpoint['uri']}/interfaces/{$server->interface_name}/sync", $configuration);
			} catch (\Throwable $ex) {
				Log::warning("Could not sync Wireguard configuration to host {$endpoint['uri']}: {$ex->getMessage()}");
			}
		}
	}
}
