<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2SearchResponseQueryExpansionInfo extends \Google\Model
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


class_alias(GoogleCloudRetailV2SearchResponseQueryExpansionInfo::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2SearchResponseQueryExpansionInfo');
