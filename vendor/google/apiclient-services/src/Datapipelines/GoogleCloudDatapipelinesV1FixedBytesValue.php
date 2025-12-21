<?php


namespace Google\Service\Datapipelines;

class GoogleCloudDatapipelinesV1FixedBytesValue extends \Google\Model
{
  
  public $value;

  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleCloudDatapipelinesV1FixedBytesValue::class, 'Google_Service_Datapipelines_GoogleCloudDatapipelinesV1FixedBytesValue');
