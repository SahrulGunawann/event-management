<?php


namespace Google\Service\AIPlatformNotebooks;

class RegisterInstanceRequest extends \Google\Model
{
  
  public $instanceId;

  
  public function setInstanceId($instanceId)
  {
    $this->instanceId = $instanceId;
  }
  
  public function getInstanceId()
  {
    return $this->instanceId;
  }
}


class_alias(RegisterInstanceRequest::class, 'Google_Service_AIPlatformNotebooks_RegisterInstanceRequest');
