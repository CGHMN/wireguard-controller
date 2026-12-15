<?php

namespace App\Jobs;

use App\Connectors\WgEndpointApiConnector;
use App\Models\Server;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class UpdateWireguardEndpoints implements ShouldQueue
{
	use Queueable;

	public Server $server;

	/**
	 * Create a new job instance.
	 */
	public function __construct(
		Server $server
	) {
		$this->server = $server->withoutRelations();
	}

	/**
	 * Execute the job.
	 */
	public function handle(): void
	{
		WgEndpointApiConnector::pushToEndpoints($this->server);
	}
}
