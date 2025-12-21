<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1EnumAttributeValues extends \Google\Collection
{
  protected $collection_key = 'values';
  protected $valuesType = GoogleCloudApihubV1AllowedValue::class;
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


class_alias(GoogleCloudApihubV1EnumAttributeValues::class, 'Google_Service_APIhub_GoogleCloudApihubV1EnumAttributeValues');
