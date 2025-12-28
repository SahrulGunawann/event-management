<?php


namespace Google\Service\Connectors;

class ExecuteSqlQueryResponse extends \Google\Collection
{
  protected $collection_key = 'results';
  
  public $results;

  
  public function setResults($results)
  {
    $this->results = $results;
  }
  
  public function getResults()
  {
    return $this->results;
  }
}


class_alias(ExecuteSqlQueryResponse::class, 'Google_Service_Connectors_ExecuteSqlQueryResponse');
