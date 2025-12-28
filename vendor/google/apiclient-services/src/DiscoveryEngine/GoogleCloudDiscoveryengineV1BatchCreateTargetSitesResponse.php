<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1BatchCreateTargetSitesResponse extends \Google\Collection
{
  protected $collection_key = 'targetSites';
  protected $targetSitesType = GoogleCloudDiscoveryengineV1TargetSite::class;
  protected $targetSitesDataType = 'array';

  
  public function setTargetSites($targetSites)
  {
    $this->targetSites = $targetSites;
  }
  
  public function getTargetSites()
  {
    return $this->targetSites;
  }
}


class_alias(GoogleCloudDiscoveryengineV1BatchCreateTargetSitesResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1BatchCreateTargetSitesResponse');
