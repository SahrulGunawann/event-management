<?php


namespace Google\Service\Connectors;

class Query extends \Google\Collection
{
  protected $collection_key = 'queryParameters';
  
  public $maxRows;
  
  public $query;
  protected $queryParametersType = QueryParameter::class;
  protected $queryParametersDataType = 'array';
  
  public $timeout;

  
  public function setMaxRows($maxRows)
  {
    $this->maxRows = $maxRows;
  }
  
  public function getMaxRows()
  {
    return $this->maxRows;
  }
  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setQueryParameters($queryParameters)
  {
    $this->queryParameters = $queryParameters;
  }
  
  public function getQueryParameters()
  {
    return $this->queryParameters;
  }
  
  public function setTimeout($timeout)
  {
    $this->timeout = $timeout;
  }
  
  public function getTimeout()
  {
    return $this->timeout;
  }
}


class_alias(Query::class, 'Google_Service_Connectors_Query');
