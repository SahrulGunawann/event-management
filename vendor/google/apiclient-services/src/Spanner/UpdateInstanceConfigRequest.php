<?php


namespace Google\Service\Spanner;

class UpdateInstanceConfigRequest extends \Google\Model
{
  protected $instanceConfigType = InstanceConfig::class;
  protected $instanceConfigDataType = '';
  
  public $updateMask;
  
  public $validateOnly;

  
  public function setInstanceConfig(InstanceConfig $instanceConfig)
  {
    $this->instanceConfig = $instanceConfig;
  }
  
  public function getInstanceConfig()
  {
    return $this->instanceConfig;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
  
  public function setValidateOnly($validateOnly)
  {
    $this->validateOnly = $validateOnly;
  }
  
  public function getValidateOnly()
  {
    return $this->validateOnly;
  }
}


class_alias(UpdateInstanceConfigRequest::class, 'Google_Service_Spanner_UpdateInstanceConfigRequest');
