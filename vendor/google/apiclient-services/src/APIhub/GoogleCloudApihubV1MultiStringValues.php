<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1MultiStringValues extends \Google\Collection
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


class_alias(GoogleCloudApihubV1MultiStringValues::class, 'Google_Service_APIhub_GoogleCloudApihubV1MultiStringValues');
