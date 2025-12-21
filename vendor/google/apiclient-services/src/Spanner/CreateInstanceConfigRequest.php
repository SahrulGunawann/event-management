<?php


namespace Google\Service\Spanner;

class CreateInstanceConfigRequest extends \Google\Model
{
  protected $instanceConfigType = InstanceConfig::class;
  protected $instanceConfigDataType = '';
  
  public $instanceConfigId;
  
  public $validateOnly;

  
  public function setInstanceConfig(InstanceConfig $instanceConfig)
  {
    $this->instanceConfig = $instanceConfig;
  }
  
  public function getInstanceConfig()
  {
    return $this->instanceConfig;
  }
  
  public function setInstanceConfigId($instanceConfigId)
  {
    $this->instanceConfigId = $instanceConfigId;
  }
  
  public function getInstanceConfigId()
  {
    return $this->instanceConfigId;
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


class_alias(CreateInstanceConfigRequest::class, 'Google_Service_Spanner_CreateInstanceConfigRequest');
