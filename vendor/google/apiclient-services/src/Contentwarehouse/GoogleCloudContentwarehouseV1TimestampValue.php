<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1TimestampValue extends \Google\Model
{
  
  public $textValue;
  
  public $timestampValue;

  
  public function setTextValue($textValue)
  {
    $this->textValue = $textValue;
  }
  
  public function getTextValue()
  {
    return $this->textValue;
  }
  
  public function setTimestampValue($timestampValue)
  {
    $this->timestampValue = $timestampValue;
  }
  
  public function getTimestampValue()
  {
    return $this->timestampValue;
  }
}


class_alias(GoogleCloudContentwarehouseV1TimestampValue::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1TimestampValue');
