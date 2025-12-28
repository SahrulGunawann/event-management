<?php


namespace Google\Service\RemoteBuildExecution\Resource;

use Google\Service\RemoteBuildExecution\BuildBazelRemoteExecutionV2WaitExecutionRequest;
use Google\Service\RemoteBuildExecution\GoogleLongrunningOperation;


class Operations extends \Google\Service\Resource
{
  
  public function waitExecution($name, BuildBazelRemoteExecutionV2WaitExecutionRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('waitExecution', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(Operations::class, 'Google_Service_RemoteBuildExecution_Resource_Operations');
