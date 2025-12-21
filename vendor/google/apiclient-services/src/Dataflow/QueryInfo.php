<?php


namespace Google\Service\Dataflow;

class QueryInfo extends \Google\Collection
{
  protected $collection_key = 'queryProperty';
  
  public $queryProperty;

  
  public function setQueryProperty($queryProperty)
  {
    $this->queryProperty = $queryProperty;
  }
  
  public function getQueryProperty()
  {
    return $this->queryProperty;
  }
}


class_alias(QueryInfo::class, 'Google_Service_Dataflow_QueryInfo');
