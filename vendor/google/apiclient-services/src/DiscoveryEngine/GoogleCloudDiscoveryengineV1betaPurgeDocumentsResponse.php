<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaPurgeDocumentsResponse extends \Google\Collection
{
  protected $collection_key = 'purgeSample';
  
  public $purgeCount;
  
  public $purgeSample;

  
  public function setPurgeCount($purgeCount)
  {
    $this->purgeCount = $purgeCount;
  }
  
  public function getPurgeCount()
  {
    return $this->purgeCount;
  }
  
  public function setPurgeSample($purgeSample)
  {
    $this->purgeSample = $purgeSample;
  }
  
  public function getPurgeSample()
  {
    return $this->purgeSample;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaPurgeDocumentsResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaPurgeDocumentsResponse');
