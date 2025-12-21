<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaSearchRequestFacetSpecFacetKey extends \Google\Collection
{
  protected $collection_key = 'restrictedValues';
  
  public $caseInsensitive;
  
  public $contains;
  protected $intervalsType = GoogleCloudDiscoveryengineV1alphaInterval::class;
  protected $intervalsDataType = 'array';
  
  public $key;
  
  public $orderBy;
  
  public $prefixes;
  
  public $restrictedValues;

  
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
  
  public function setRestrictedValues($restrictedValues)
  {
    $this->restrictedValues = $restrictedValues;
  }
  
  public function getRestrictedValues()
  {
    return $this->restrictedValues;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaSearchRequestFacetSpecFacetKey::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaSearchRequestFacetSpecFacetKey');
