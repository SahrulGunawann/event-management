<?php


namespace Google\Service\CloudDeploy;

class Config extends \Google\Collection
{
  protected $collection_key = 'supportedVersions';
  
  public $defaultSkaffoldVersion;
  protected $defaultToolVersionsType = ToolVersions::class;
  protected $defaultToolVersionsDataType = '';
  
  public $name;
  protected $supportedVersionsType = SkaffoldVersion::class;
  protected $supportedVersionsDataType = 'array';

  
  public function setDefaultSkaffoldVersion($defaultSkaffoldVersion)
  {
    $this->defaultSkaffoldVersion = $defaultSkaffoldVersion;
  }
  
  public function getDefaultSkaffoldVersion()
  {
    return $this->defaultSkaffoldVersion;
  }
  
  public function setDefaultToolVersions(ToolVersions $defaultToolVersions)
  {
    $this->defaultToolVersions = $defaultToolVersions;
  }
  
  public function getDefaultToolVersions()
  {
    return $this->defaultToolVersions;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSupportedVersions($supportedVersions)
  {
    $this->supportedVersions = $supportedVersions;
  }
  
  public function getSupportedVersions()
  {
    return $this->supportedVersions;
  }
}


class_alias(Config::class, 'Google_Service_CloudDeploy_Config');
