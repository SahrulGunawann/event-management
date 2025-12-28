<?php


namespace Google\Service\Connectors;

class ConnectorVersion extends \Google\Collection
{
  protected $collection_key = 'roleGrants';
  protected $authConfigTemplatesType = AuthConfigTemplate::class;
  protected $authConfigTemplatesDataType = 'array';
  protected $configVariableTemplatesType = ConfigVariableTemplate::class;
  protected $configVariableTemplatesDataType = 'array';
  
  public $createTime;
  
  public $displayName;
  protected $egressControlConfigType = EgressControlConfig::class;
  protected $egressControlConfigDataType = '';
  
  public $labels;
  
  public $launchStage;
  
  public $name;
  
  public $releaseVersion;
  protected $roleGrantType = RoleGrant::class;
  protected $roleGrantDataType = '';
  protected $roleGrantsType = RoleGrant::class;
  protected $roleGrantsDataType = 'array';
  protected $supportedRuntimeFeaturesType = SupportedRuntimeFeatures::class;
  protected $supportedRuntimeFeaturesDataType = '';
  
  public $updateTime;

  
  public function setAuthConfigTemplates($authConfigTemplates)
  {
    $this->authConfigTemplates = $authConfigTemplates;
  }
  
  public function getAuthConfigTemplates()
  {
    return $this->authConfigTemplates;
  }
  
  public function setConfigVariableTemplates($configVariableTemplates)
  {
    $this->configVariableTemplates = $configVariableTemplates;
  }
  
  public function getConfigVariableTemplates()
  {
    return $this->configVariableTemplates;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEgressControlConfig(EgressControlConfig $egressControlConfig)
  {
    $this->egressControlConfig = $egressControlConfig;
  }
  
  public function getEgressControlConfig()
  {
    return $this->egressControlConfig;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLaunchStage($launchStage)
  {
    $this->launchStage = $launchStage;
  }
  
  public function getLaunchStage()
  {
    return $this->launchStage;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setReleaseVersion($releaseVersion)
  {
    $this->releaseVersion = $releaseVersion;
  }
  
  public function getReleaseVersion()
  {
    return $this->releaseVersion;
  }
  
  public function setRoleGrant(RoleGrant $roleGrant)
  {
    $this->roleGrant = $roleGrant;
  }
  
  public function getRoleGrant()
  {
    return $this->roleGrant;
  }
  
  public function setRoleGrants($roleGrants)
  {
    $this->roleGrants = $roleGrants;
  }
  
  public function getRoleGrants()
  {
    return $this->roleGrants;
  }
  
  public function setSupportedRuntimeFeatures(SupportedRuntimeFeatures $supportedRuntimeFeatures)
  {
    $this->supportedRuntimeFeatures = $supportedRuntimeFeatures;
  }
  
  public function getSupportedRuntimeFeatures()
  {
    return $this->supportedRuntimeFeatures;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(ConnectorVersion::class, 'Google_Service_Connectors_ConnectorVersion');
