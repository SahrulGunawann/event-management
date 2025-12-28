<?php


namespace Google\Service\Connectors;

class ExecuteSqlQueryRequest extends \Google\Model
{
  protected $queryType = Query::class;
  protected $queryDataType = '';

  
  public function setQuery(Query $query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
}


class_alias(ExecuteSqlQueryRequest::class, 'Google_Service_Connectors_ExecuteSqlQueryRequest');
