<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2SearchRequestFacetSpecFacetKey extends \Google\Collection
{
  protected $collection_key = 'restrictedValues';
  
  public $caseInsensitive;
  
  public $contains;
  protected $intervalsType = GoogleCloudRetailV2Interval::class;
  protected $intervalsDataType = 'array';
  
  public $key;
  
  public $orderBy;
  
  public $prefixes;
  
  public $query;
  
  public $restrictedValues;
  
  public $returnMinMax;

  
  public function setCaseInsensitive($caseInsensitive)
  {
    $this->caseInsensitive = $caseInsensitive;
  }
  
  public function getCaseInsensitive()
  {
    return $this->caseInsensitive;
  }
  
  public function setContains($contains)
  {
    $this->contains = $contains;
  }
  
  public function getContains()
  {
    return $this->contains;
  }
  
  public function setIntervals($intervals)
  {
    $this->intervals = $intervals;
  }
  
  public function getIntervals()
  {
    return $this->intervals;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setOrderBy($orderBy)
  {
    $this->orderBy = $orderBy;
  }
  
  public function getOrderBy()
  {
    return $this->orderBy;
  }
  
  public function setPrefixes($prefixes)
  {
    $this->prefixes = $prefixes;
  }
  
  public function getPrefixes()
  {
    return $this->prefixes;
  }
  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setRestrictedValues($restrictedValues)
  {
    $this->restrictedValues = $restrictedValues;
  }
  
  public function getRestrictedValues()
  {
    return $this->restrictedValues;
  }
  
  public function setReturnMinMax($returnMinMax)
  {
    $this->returnMinMax = $returnMinMax;
  }
  
  public function getReturnMinMax()
  {
    return $this->returnMinMax;
  }
}


class_alias(GoogleCloudRetailV2SearchRequestFacetSpecFacetKey::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2SearchRequestFacetSpecFacetKey');
