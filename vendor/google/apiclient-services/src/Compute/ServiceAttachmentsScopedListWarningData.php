<?php


namespace Google\Service\Compute;

class ServiceAttachmentsScopedListWarningData extends \Google\Model
{
  
  public $key;
  
  public $value;

  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(ServiceAttachmentsScopedListWarningData::class, 'Google_Service_Compute_ServiceAttachmentsScopedListWarningData');
