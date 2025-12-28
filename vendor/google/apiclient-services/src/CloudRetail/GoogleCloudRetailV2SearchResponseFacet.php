<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2SearchResponseFacet extends \Google\Collection
{
  protected $collection_key = 'values';
  
  public $dynamicFacet;
  
  public $key;
  protected $valuesType = GoogleCloudRetailV2SearchResponseFacetFacetValue::class;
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


class_alias(GoogleCloudRetailV2SearchResponseFacet::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2SearchResponseFacet');
