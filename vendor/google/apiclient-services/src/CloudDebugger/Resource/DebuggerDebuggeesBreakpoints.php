<?php


namespace Google\Service\CloudDebugger\Resource;

use Google\Service\CloudDebugger\Breakpoint;
use Google\Service\CloudDebugger\ClouddebuggerEmpty;
use Google\Service\CloudDebugger\GetBreakpointResponse;
use Google\Service\CloudDebugger\ListBreakpointsResponse;
use Google\Service\CloudDebugger\SetBreakpointResponse;


class DebuggerDebuggeesBreakpoints extends \Google\Service\Resource
{
  
  public function delete($debuggeeId, $breakpointId, $optParams = [])
  {
    $params = ['debuggeeId' => $debuggeeId, 'breakpointId' => $breakpointId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], ClouddebuggerEmpty::class);
  }
  
  public function get($debuggeeId, $breakpointId, $optParams = [])
  {
    $params = ['debuggeeId' => $debuggeeId, 'breakpointId' => $breakpointId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GetBreakpointResponse::class);
  }
  
  public function listDebuggerDebuggeesBreakpoints($debuggeeId, $optParams = [])
  {
    $params = ['debuggeeId' => $debuggeeId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListBreakpointsResponse::class);
  }
  
  public function set($debuggeeId, Breakpoint $postBody, $optParams = [])
  {
    $params = ['debuggeeId' => $debuggeeId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('set', [$params], SetBreakpointResponse::class);
  }
}


class_alias(DebuggerDebuggeesBreakpoints::class, 'Google_Service_CloudDebugger_Resource_DebuggerDebuggeesBreakpoints');
