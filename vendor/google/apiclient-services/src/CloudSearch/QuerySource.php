<?php


namespace Google\Service\CloudSearch;

class QuerySource extends \Google\Collection
{
  protected $collection_key = 'operators';
  
  public $displayName;
  protected $operatorsType = QueryOperator::class;
  protected $operatorsDataType = 'array';
  
  public $shortName;
  protected $sourceType = Source::class;
  protected $sourceDataType = '';

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setOperators($operators)
  {
    $this->operators = $operators;
  }
  
  public function getOperators()
  {
    return $this->operators;
  }
  
  public function setShortName($shortName)
  {
    $this->shortName = $shortName;
  }
  
  public function getShortName()
  {
    return $this->shortName;
  }
  
  public function setSource(Source $source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
}


class_alias(QuerySource::class, 'Google_Service_CloudSearch_QuerySource');
