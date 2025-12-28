<?php


namespace Google\Service\CloudSearch;

class TriggerKey extends \Google\Model
{
  
  public $instanceId;
  
  public $type;

  
  public function setInstanceId($instanceId)
  {
    $this->instanceId = $instanceId;
  }
  
  public function getInstanceId()
  {
    return $this->instanceId;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(TriggerKey::class, 'Google_Service_CloudSearch_TriggerKey');
