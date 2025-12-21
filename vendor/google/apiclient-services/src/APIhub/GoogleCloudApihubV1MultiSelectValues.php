<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1MultiSelectValues extends \Google\Collection
{
  protected $collection_key = 'values';
  protected $valuesType = GoogleCloudApihubV1ConfigValueOption::class;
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


class_alias(GoogleCloudApihubV1MultiSelectValues::class, 'Google_Service_APIhub_GoogleCloudApihubV1MultiSelectValues');
