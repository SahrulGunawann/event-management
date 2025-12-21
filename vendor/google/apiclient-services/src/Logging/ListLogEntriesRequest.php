<?php


namespace Google\Service\Logging;

class ListLogEntriesRequest extends \Google\Collection
{
  protected $collection_key = 'resourceNames';
  
  public $filter;
  
  public $orderBy;
  
  public $pageSize;
  
  public $pageToken;
  
  public $projectIds;
  
  public $resourceNames;

  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setOrderBy($orderBy)
  {
    $this->orderBy = $orderBy;
  }
  
  public function getOrderBy()
  {
    return $this->orderBy;
  }
  
  public function setPageSize($pageSize)
  {
    $this->pageSize = $pageSize;
  }
  
  public function getPageSize()
  {
    return $this->pageSize;
  }
  
  public function setPageToken($pageToken)
  {
    $this->pageToken = $pageToken;
  }
  
  public function getPageToken()
  {
    return $this->pageToken;
  }
  
  public function setProjectIds($projectIds)
  {
    $this->projectIds = $projectIds;
  }
  
  public function getProjectIds()
  {
    return $this->projectIds;
  }
  
  public function setResourceNames($resourceNames)
  {
    $this->resourceNames = $resourceNames;
  }
  
  public function getResourceNames()
  {
    return $this->resourceNames;
  }
}


class_alias(ListLogEntriesRequest::class, 'Google_Service_Logging_ListLogEntriesRequest');
