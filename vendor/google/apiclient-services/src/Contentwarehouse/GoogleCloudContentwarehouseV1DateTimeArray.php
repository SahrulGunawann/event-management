<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1DateTimeArray extends \Google\Collection
{
  protected $collection_key = 'values';
  protected $valuesType = GoogleTypeDateTime::class;
  protected $valuesDataType = 'array';

  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(GoogleCloudContentwarehouseV1DateTimeArray::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1DateTimeArray');
