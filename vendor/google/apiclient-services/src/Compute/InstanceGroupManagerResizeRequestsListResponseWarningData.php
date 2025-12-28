<?php


namespace Google\Service\Compute;

class InstanceGroupManagerResizeRequestsListResponseWarningData extends \Google\Model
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


class_alias(InstanceGroupManagerResizeRequestsListResponseWarningData::class, 'Google_Service_Compute_InstanceGroupManagerResizeRequestsListResponseWarningData');
