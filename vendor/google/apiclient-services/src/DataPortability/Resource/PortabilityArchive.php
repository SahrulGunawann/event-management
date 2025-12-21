<?php


namespace Google\Service\DataPortability\Resource;

use Google\Service\DataPortability\InitiatePortabilityArchiveRequest;
use Google\Service\DataPortability\InitiatePortabilityArchiveResponse;


class PortabilityArchive extends \Google\Service\Resource
{
  
  public function initiate(InitiatePortabilityArchiveRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('initiate', [$params], InitiatePortabilityArchiveResponse::class);
  }
}


class_alias(PortabilityArchive::class, 'Google_Service_DataPortability_Resource_PortabilityArchive');
