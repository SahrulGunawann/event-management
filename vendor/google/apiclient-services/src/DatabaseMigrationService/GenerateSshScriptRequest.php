<?php


namespace Google\Service\DatabaseMigrationService;

class GenerateSshScriptRequest extends \Google\Model
{
  
  public $vm;
  protected $vmCreationConfigType = VmCreationConfig::class;
  protected $vmCreationConfigDataType = '';
  
  public $vmPort;
  protected $vmSelectionConfigType = VmSelectionConfig::class;
  protected $vmSelectionConfigDataType = '';

  
  public function setVm($vm)
  {
    $this->vm = $vm;
  }
  
  public function getVm()
  {
    return $this->vm;
  }
  
  public function setVmCreationConfig(VmCreationConfig $vmCreationConfig)
  {
    $this->vmCreationConfig = $vmCreationConfig;
  }
  
  public function getVmCreationConfig()
  {
    return $this->vmCreationConfig;
  }
  
  public function setVmPort($vmPort)
  {
    $this->vmPort = $vmPort;
  }
  
  public function getVmPort()
  {
    return $this->vmPort;
  }
  
  public function setVmSelectionConfig(VmSelectionConfig $vmSelectionConfig)
  {
    $this->vmSelectionConfig = $vmSelectionConfig;
  }
  
  public function getVmSelectionConfig()
  {
    return $this->vmSelectionConfig;
  }
}


class_alias(GenerateSshScriptRequest::class, 'Google_Service_DatabaseMigrationService_GenerateSshScriptRequest');
