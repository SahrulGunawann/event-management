<?php


namespace Google\Service\MigrationCenterAPI;

class PreferenceSet extends \Google\Model
{
  
  public $createTime;
  
  public $description;
  
  public $displayName;
  
  public $name;
  
  public $updateTime;
  protected $virtualMachinePreferencesType = VirtualMachinePreferences::class;
  protected $virtualMachinePreferencesDataType = '';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setVirtualMachinePreferences(VirtualMachinePreferences $virtualMachinePreferences)
  {
    $this->virtualMachinePreferences = $virtualMachinePreferences;
  }
  
  public function getVirtualMachinePreferences()
  {
    return $this->virtualMachinePreferences;
  }
}


class_alias(PreferenceSet::class, 'Google_Service_MigrationCenterAPI_PreferenceSet');
