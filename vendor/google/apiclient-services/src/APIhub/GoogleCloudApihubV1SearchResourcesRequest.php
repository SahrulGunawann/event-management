<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1SearchResourcesRequest extends \Google\Model
{
  
  public $filter;
  
  public $pageSize;
  
  public $pageToken;
  
  public $query;

  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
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
  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
}


class_alias(GoogleCloudApihubV1SearchResourcesRequest::class, 'Google_Service_APIhub_GoogleCloudApihubV1SearchResourcesRequest');
