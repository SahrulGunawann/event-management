<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaSearchResponseQueryExpansionInfo extends \Google\Model
{
  
  public $expandedQuery;
  
  public $pinnedResultCount;

  
  public function setExpandedQuery($expandedQuery)
  {
    $this->expandedQuery = $expandedQuery;
  }
  
  public function getExpandedQuery()
  {
    return $this->expandedQuery;
  }
  
  public function setPinnedResultCount($pinnedResultCount)
  {
    $this->pinnedResultCount = $pinnedResultCount;
  }
  
  public function getPinnedResultCount()
  {
    return $this->pinnedResultCount;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaSearchResponseQueryExpansionInfo::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaSearchResponseQueryExpansionInfo');
