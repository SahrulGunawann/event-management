<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1EnumArray extends \Google\Collection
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


class_alias(GoogleCloudContentwarehouseV1EnumArray::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1EnumArray');
