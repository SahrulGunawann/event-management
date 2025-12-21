<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1GenerateGroundedContentRequestGroundingSourceSearchSource extends \Google\Model
{
  
  public $filter;
  
  public $maxResultCount;
  
  public $safeSearch;
  
  public $servingConfig;

  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setMaxResultCount($maxResultCount)
  {
    $this->maxResultCount = $maxResultCount;
  }
  
  public function getMaxResultCount()
  {
    return $this->maxResultCount;
  }
  
  public function setSafeSearch($safeSearch)
  {
    $this->safeSearch = $safeSearch;
  }
  
  public function getSafeSearch()
  {
    return $this->safeSearch;
  }
  
  public function setServingConfig($servingConfig)
  {
    $this->servingConfig = $servingConfig;
  }
  
  public function getServingConfig()
  {
    return $this->servingConfig;
  }
}


class_alias(GoogleCloudDiscoveryengineV1GenerateGroundedContentRequestGroundingSourceSearchSource::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1GenerateGroundedContentRequestGroundingSourceSearchSource');
