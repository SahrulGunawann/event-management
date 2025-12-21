<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaRecrawlUrisRequest extends \Google\Collection
{
  protected $collection_key = 'uris';
  
  public $uris;

  
  public function setUris($uris)
  {
    $this->uris = $uris;
  }
  
  public function getUris()
  {
    return $this->uris;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaRecrawlUrisRequest::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaRecrawlUrisRequest');
