<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1FloatArray extends \Google\Collection
{
  protected $collection_key = 'values';
  
  public $values;

  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(GoogleCloudContentwarehouseV1FloatArray::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1FloatArray');
