<?php


namespace Google\Service\RemoteBuildExecution\Resource;

use Google\Service\RemoteBuildExecution\BuildBazelRemoteExecutionV2ActionResult;


class ActionResults extends \Google\Service\Resource
{
  
  public function get($instanceName, $hash, $sizeBytes, $optParams = [])
  {
    $params = ['instanceName' => $instanceName, 'hash' => $hash, 'sizeBytes' => $sizeBytes];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], BuildBazelRemoteExecutionV2ActionResult::class);
  }
  
  public function update($instanceName, $hash, $sizeBytes, BuildBazelRemoteExecutionV2ActionResult $postBody, $optParams = [])
  {
    $params = ['instanceName' => $instanceName, 'hash' => $hash, 'sizeBytes' => $sizeBytes, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], BuildBazelRemoteExecutionV2ActionResult::class);
  }
}


class_alias(ActionResults::class, 'Google_Service_RemoteBuildExecution_Resource_ActionResults');
