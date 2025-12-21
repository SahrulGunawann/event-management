<?php


namespace Google\Service\CloudSourceRepositories;

class ProjectConfig extends \Google\Model
{
  
  public $enablePrivateKeyCheck;
  
  public $name;
  protected $pubsubConfigsType = PubsubConfig::class;
  protected $pubsubConfigsDataType = 'map';

  
  public function setEnablePrivateKeyCheck($enablePrivateKeyCheck)
  {
    $this->enablePrivateKeyCheck = $enablePrivateKeyCheck;
  }
  
  public function getEnablePrivateKeyCheck()
  {
    return $this->enablePrivateKeyCheck;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPubsubConfigs($pubsubConfigs)
  {
    $this->pubsubConfigs = $pubsubConfigs;
  }
  
  public function getPubsubConfigs()
  {
    return $this->pubsubConfigs;
  }
}


class_alias(ProjectConfig::class, 'Google_Service_CloudSourceRepositories_ProjectConfig');
