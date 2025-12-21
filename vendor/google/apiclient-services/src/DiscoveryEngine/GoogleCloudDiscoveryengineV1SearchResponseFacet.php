<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1SearchResponseFacet extends \Google\Collection
{
  protected $collection_key = 'values';
  
  public $dynamicFacet;
  
  public $key;
  protected $valuesType = GoogleCloudDiscoveryengineV1SearchResponseFacetFacetValue::class;
  protected $valuesDataType = 'array';

  
  public function setDynamicFacet($dynamicFacet)
  {
    $this->dynamicFacet = $dynamicFacet;
  }
  
  public function getDynamicFacet()
  {
    return $this->dynamicFacet;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(GoogleCloudDiscoveryengineV1SearchResponseFacet::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1SearchResponseFacet');
