<?php


namespace Google\Service\Bigquery;

class ForeignViewDefinition extends \Google\Model
{
  
  public $dialect;
  
  public $query;

  
  public function setDialect($dialect)
  {
    $this->dialect = $dialect;
  }
  
  public function getDialect()
  {
    return $this->dialect;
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


class_alias(ForeignViewDefinition::class, 'Google_Service_Bigquery_ForeignViewDefinition');
