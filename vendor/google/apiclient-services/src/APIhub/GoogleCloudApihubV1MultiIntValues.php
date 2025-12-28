<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1MultiIntValues extends \Google\Collection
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


class_alias(GoogleCloudApihubV1MultiIntValues::class, 'Google_Service_APIhub_GoogleCloudApihubV1MultiIntValues');
