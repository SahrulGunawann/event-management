<?php


namespace Google\Service\Connectors;

class Connection extends \Google\Collection
{
  protected $collection_key = 'configVariables';
  protected $authConfigType = AuthConfig::class;
  protected $authConfigDataType = '';
  protected $configVariablesType = ConfigVariable::class;
  protected $configVariablesDataType = 'array';
  
  public $connectorVersion;
  
  public $createTime;
  
  public $description;
  
  public $envoyImageLocation;
  
  public $imageLocation;
  
  public $labels;
  protected $lockConfigType = LockConfig::class;
  protected $lockConfigDataType = '';
  
  public $name;
  
  public $serviceAccount;
  
  public $serviceDirectory;
  protected $statusType = ConnectionStatus::class;
  protected $statusDataType = '';
  
  public $suspended;
  
  public $updateTime;

  
  public function setAuthConfig(AuthConfig $authConfig)
  {
    $this->authConfig = $authConfig;
  }
  
  public function getAuthConfig()
  {
    return $this->authConfig;
  }
  
  public function setConfigVariables($configVariables)
  {
    $this->configVariables = $configVariables;
  }
  
  public function getConfigVariables()
  {
    return $this->configVariables;
  }
  
  public function setConnectorVersion($connectorVersion)
  {
    $this->connectorVersion = $connectorVersion;
  }
  
  public function getConnectorVersion()
  {
    return $this->connectorVersion;
  }
  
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
  
  public function setEnvoyImageLocation($envoyImageLocation)
  {
    $this->envoyImageLocation = $envoyImageLocation;
  }
  
  public function getEnvoyImageLocation()
  {
    return $this->envoyImageLocation;
  }
  
  public function setImageLocation($imageLocation)
  {
    $this->imageLocation = $imageLocation;
  }
  
  public function getImageLocation()
  {
    return $this->imageLocation;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLockConfig(LockConfig $lockConfig)
  {
    $this->lockConfig = $lockConfig;
  }
  
  public function getLockConfig()
  {
    return $this->lockConfig;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setServiceDirectory($serviceDirectory)
  {
    $this->serviceDirectory = $serviceDirectory;
  }
  
  public function getServiceDirectory()
  {
    return $this->serviceDirectory;
  }
  
  public function setStatus(ConnectionStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setSuspended($suspended)
  {
    $this->suspended = $suspended;
  }
  
  public function getSuspended()
  {
    return $this->suspended;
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


class_alias(Connection::class, 'Google_Service_Connectors_Connection');
