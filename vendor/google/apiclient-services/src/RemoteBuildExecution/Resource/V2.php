<?php


namespace Google\Service\RemoteBuildExecution\Resource;

use Google\Service\RemoteBuildExecution\BuildBazelRemoteExecutionV2ServerCapabilities;


class V2 extends \Google\Service\Resource
{
  
  public function getCapabilities($instanceName, $optParams = [])
  {
    $params = ['instanceName' => $instanceName];
    $params = array_merge($params, $optParams);
    return $this->call('getCapabilities', [$params], BuildBazelRemoteExecutionV2ServerCapabilities::class);
  }
}


class_alias(V2::class, 'Google_Service_RemoteBuildExecution_Resource_V2');
