<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2CatalogAttributeFacetConfigMergedFacetValue extends \Google\Collection
{
  protected $collection_key = 'values';
  
  public $mergedValue;
  
  public $values;

  
  public function setMergedValue($mergedValue)
  {
    $this->mergedValue = $mergedValue;
  }
  
  public function getMergedValue()
  {
    return $this->mergedValue;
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


class_alias(GoogleCloudRetailV2CatalogAttributeFacetConfigMergedFacetValue::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2CatalogAttributeFacetConfigMergedFacetValue');
