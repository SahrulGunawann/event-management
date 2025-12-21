<?php


namespace Google\Service\Monitoring;

class QueryTimeSeriesRequest extends \Google\Model
{
  
  public $pageSize;
  
  public $pageToken;
  
  public $query;

  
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


class_alias(QueryTimeSeriesRequest::class, 'Google_Service_Monitoring_QueryTimeSeriesRequest');
