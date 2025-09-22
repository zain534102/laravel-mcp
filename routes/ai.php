<?php

use App\Mcp\Servers\MyAppServer;
use Laravel\Mcp\Facades\Mcp;

Mcp::local('my-app-server', MyAppServer::class);
