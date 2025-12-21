<?php


namespace Google\Service\Dataproc;

class QueryList extends \Google\Collection
{
  protected $collection_key = 'queries';
  
  public $queries;

  
  public function setQueries($queries)
  {
    $this->queries = $queries;
  }
  
  public function getQueries()
  {
    return $this->queries;
  }
}


class_alias(QueryList::class, 'Google_Service_Dataproc_QueryList');
