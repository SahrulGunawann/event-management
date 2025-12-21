<?php


namespace Google\Service\CloudSearch;

class QueryActivity extends \Google\Model
{
  
  public $query;

  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
}


class_alias(QueryActivity::class, 'Google_Service_CloudSearch_QueryActivity');
