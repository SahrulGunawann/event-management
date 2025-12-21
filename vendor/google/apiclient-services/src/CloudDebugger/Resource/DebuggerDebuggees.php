<?php


namespace Google\Service\CloudDebugger\Resource;

use Google\Service\CloudDebugger\ListDebuggeesResponse;


class DebuggerDebuggees extends \Google\Service\Resource
{
  
  public function listDebuggerDebuggees($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListDebuggeesResponse::class);
  }
}


class_alias(DebuggerDebuggees::class, 'Google_Service_CloudDebugger_Resource_DebuggerDebuggees');
