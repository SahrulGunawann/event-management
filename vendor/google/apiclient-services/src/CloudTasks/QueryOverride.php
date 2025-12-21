<?php


namespace Google\Service\CloudTasks;

class QueryOverride extends \Google\Model
{
  
  public $queryParams;

  
  public function setQueryParams($queryParams)
  {
    $this->queryParams = $queryParams;
  }
  
  public function getQueryParams()
  {
    return $this->queryParams;
  }
}


class_alias(QueryOverride::class, 'Google_Service_CloudTasks_QueryOverride');
