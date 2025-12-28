<?php


namespace Google\Service\CloudDebugger\Resource;

use Google\Service\CloudDebugger\ListActiveBreakpointsResponse;
use Google\Service\CloudDebugger\UpdateActiveBreakpointRequest;
use Google\Service\CloudDebugger\UpdateActiveBreakpointResponse;


class ControllerDebuggeesBreakpoints extends \Google\Service\Resource
{
  
  public function listControllerDebuggeesBreakpoints($debuggeeId, $optParams = [])
  {
    $params = ['debuggeeId' => $debuggeeId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListActiveBreakpointsResponse::class);
  }
  
  public function update($debuggeeId, $id, UpdateActiveBreakpointRequest $postBody, $optParams = [])
  {
    $params = ['debuggeeId' => $debuggeeId, 'id' => $id, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], UpdateActiveBreakpointResponse::class);
  }
}


class_alias(ControllerDebuggeesBreakpoints::class, 'Google_Service_CloudDebugger_Resource_ControllerDebuggeesBreakpoints');
