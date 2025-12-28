<?php


namespace Google\Service\RemoteBuildExecution\Resource;

use Google\Service\RemoteBuildExecution\BuildBazelRemoteExecutionV2ExecuteRequest;
use Google\Service\RemoteBuildExecution\GoogleLongrunningOperation;


class Actions extends \Google\Service\Resource
{
  
  public function execute($instanceName, BuildBazelRemoteExecutionV2ExecuteRequest $postBody, $optParams = [])
  {
    $params = ['instanceName' => $instanceName, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('execute', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(Actions::class, 'Google_Service_RemoteBuildExecution_Resource_Actions');
