<?php


namespace Google\Service\DataPortability\Resource;

use Google\Service\DataPortability\CancelPortabilityArchiveRequest;
use Google\Service\DataPortability\CancelPortabilityArchiveResponse;
use Google\Service\DataPortability\PortabilityArchiveState;
use Google\Service\DataPortability\RetryPortabilityArchiveRequest;
use Google\Service\DataPortability\RetryPortabilityArchiveResponse;


class ArchiveJobs extends \Google\Service\Resource
{
  
  public function cancel($name, CancelPortabilityArchiveRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], CancelPortabilityArchiveResponse::class);
  }
  
  public function getPortabilityArchiveState($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getPortabilityArchiveState', [$params], PortabilityArchiveState::class);
  }
  
  public function retry($name, RetryPortabilityArchiveRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('retry', [$params], RetryPortabilityArchiveResponse::class);
  }
}


class_alias(ArchiveJobs::class, 'Google_Service_DataPortability_Resource_ArchiveJobs');
