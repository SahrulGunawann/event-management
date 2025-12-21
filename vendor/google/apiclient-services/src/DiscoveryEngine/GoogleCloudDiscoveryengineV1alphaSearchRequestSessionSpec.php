<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaSearchRequestSessionSpec extends \Google\Model
{
  
  public $queryId;
  
  public $searchResultPersistenceCount;

  
  public function setQueryId($queryId)
  {
    $this->queryId = $queryId;
  }
  
  public function getQueryId()
  {
    return $this->queryId;
  }
  
  public function setSearchResultPersistenceCount($searchResultPersistenceCount)
  {
    $this->searchResultPersistenceCount = $searchResultPersistenceCount;
  }
  
  public function getSearchResultPersistenceCount()
  {
    return $this->searchResultPersistenceCount;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaSearchRequestSessionSpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaSearchRequestSessionSpec');
