<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1FetchDomainVerificationStatusResponse extends \Google\Collection
{
  protected $collection_key = 'targetSites';
  
  public $nextPageToken;
  protected $targetSitesType = GoogleCloudDiscoveryengineV1TargetSite::class;
  protected $targetSitesDataType = 'array';
  
  public $totalSize;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTargetSites($targetSites)
  {
    $this->targetSites = $targetSites;
  }
  
  public function getTargetSites()
  {
    return $this->targetSites;
  }
  
  public function setTotalSize($totalSize)
  {
    $this->totalSize = $totalSize;
  }
  
  public function getTotalSize()
  {
    return $this->totalSize;
  }
}


class_alias(GoogleCloudDiscoveryengineV1FetchDomainVerificationStatusResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1FetchDomainVerificationStatusResponse');
