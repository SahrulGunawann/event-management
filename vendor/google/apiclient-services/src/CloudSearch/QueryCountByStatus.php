<?php


namespace Google\Service\CloudSearch;

class QueryCountByStatus extends \Google\Model
{
  
  public $count;
  
  public $statusCode;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setStatusCode($statusCode)
  {
    $this->statusCode = $statusCode;
  }
  
  public function getStatusCode()
  {
    return $this->statusCode;
  }
}


class_alias(QueryCountByStatus::class, 'Google_Service_CloudSearch_QueryCountByStatus');
