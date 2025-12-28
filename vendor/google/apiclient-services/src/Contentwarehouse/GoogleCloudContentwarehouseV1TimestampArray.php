<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1TimestampArray extends \Google\Collection
{
  protected $collection_key = 'values';
  protected $valuesType = GoogleCloudContentwarehouseV1TimestampValue::class;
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


class_alias(GoogleCloudContentwarehouseV1TimestampArray::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1TimestampArray');
