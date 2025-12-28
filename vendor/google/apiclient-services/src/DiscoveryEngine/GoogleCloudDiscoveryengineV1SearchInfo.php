<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1SearchInfo extends \Google\Model
{
  
  public $offset;
  
  public $orderBy;
  
  public $searchQuery;

  
  public function setOffset($offset)
  {
    $this->offset = $offset;
  }
  
  public function getOffset()
  {
    return $this->offset;
  }
  
  public function setOrderBy($orderBy)
  {
    $this->orderBy = $orderBy;
  }
  
  public function getOrderBy()
  {
    return $this->orderBy;
  }
  
  public function setSearchQuery($searchQuery)
  {
    $this->searchQuery = $searchQuery;
  }
  
  public function getSearchQuery()
  {
    return $this->searchQuery;
  }
}


class_alias(GoogleCloudDiscoveryengineV1SearchInfo::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1SearchInfo');
