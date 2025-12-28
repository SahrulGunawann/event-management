<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1StringAttributeValues extends \Google\Collection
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


class_alias(GoogleCloudApihubV1StringAttributeValues::class, 'Google_Service_APIhub_GoogleCloudApihubV1StringAttributeValues');
