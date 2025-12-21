<?php


namespace Google\Service\CloudTalentSolution;

class CustomAttribute extends \Google\Collection
{
  protected $collection_key = 'stringValues';
  
  public $filterable;
  
  public $keywordSearchable;
  
  public $longValues;
  
  public $stringValues;

  
  public function setFilterable($filterable)
  {
    $this->filterable = $filterable;
  }
  
  public function getFilterable()
  {
    return $this->filterable;
  }
  
  public function setKeywordSearchable($keywordSearchable)
  {
    $this->keywordSearchable = $keywordSearchable;
  }
  
  public function getKeywordSearchable()
  {
    return $this->keywordSearchable;
  }
  
  public function setLongValues($longValues)
  {
    $this->longValues = $longValues;
  }
  
  public function getLongValues()
  {
    return $this->longValues;
  }
  
  public function setStringValues($stringValues)
  {
    $this->stringValues = $stringValues;
  }
  
  public function getStringValues()
  {
    return $this->stringValues;
  }
}


class_alias(CustomAttribute::class, 'Google_Service_CloudTalentSolution_CustomAttribute');
