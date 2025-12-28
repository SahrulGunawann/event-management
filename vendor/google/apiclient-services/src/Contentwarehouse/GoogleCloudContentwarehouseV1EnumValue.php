<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1EnumValue extends \Google\Model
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


class_alias(GoogleCloudContentwarehouseV1EnumValue::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1EnumValue');
