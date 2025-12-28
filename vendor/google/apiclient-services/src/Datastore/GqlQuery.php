<?php


namespace Google\Service\Datastore;

class GqlQuery extends \Google\Collection
{
  protected $collection_key = 'positionalBindings';
  
  public $allowLiterals;
  protected $namedBindingsType = GqlQueryParameter::class;
  protected $namedBindingsDataType = 'map';
  protected $positionalBindingsType = GqlQueryParameter::class;
  protected $positionalBindingsDataType = 'array';
  
  public $queryString;

  
  public function setAllowLiterals($allowLiterals)
  {
    $this->allowLiterals = $allowLiterals;
  }
  
  public function getAllowLiterals()
  {
    return $this->allowLiterals;
  }
  
  public function setNamedBindings($namedBindings)
  {
    $this->namedBindings = $namedBindings;
  }
  
  public function getNamedBindings()
  {
    return $this->namedBindings;
  }
  
  public function setPositionalBindings($positionalBindings)
  {
    $this->positionalBindings = $positionalBindings;
  }
  
  public function getPositionalBindings()
  {
    return $this->positionalBindings;
  }
  
  public function setQueryString($queryString)
  {
    $this->queryString = $queryString;
  }
  
  public function getQueryString()
  {
    return $this->queryString;
  }
}


class_alias(GqlQuery::class, 'Google_Service_Datastore_GqlQuery');
