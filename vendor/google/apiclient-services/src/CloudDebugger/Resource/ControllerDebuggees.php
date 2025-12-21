<?php


namespace Google\Service\CloudDebugger\Resource;

use Google\Service\CloudDebugger\RegisterDebuggeeRequest;
use Google\Service\CloudDebugger\RegisterDebuggeeResponse;


class ControllerDebuggees extends \Google\Service\Resource
{
  
  public function register(RegisterDebuggeeRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('register', [$params], RegisterDebuggeeResponse::class);
  }
}


class_alias(ControllerDebuggees::class, 'Google_Service_CloudDebugger_Resource_ControllerDebuggees');
