<?php


namespace Google\Service\VMMigrationService;

class DatacenterConnector extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_OFFLINE = 'OFFLINE';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public $applianceInfrastructureVersion;
  
  public $applianceSoftwareVersion;
  protected $availableVersionsType = AvailableUpdates::class;
  protected $availableVersionsDataType = '';
  
  public $bucket;
  
  public $createTime;
  protected $errorType = Status::class;
  protected $errorDataType = '';
  
  public $name;
  
  public $registrationId;
  
  public $serviceAccount;
  
  public $state;
  
  public $stateTime;
  
  public $updateTime;
  protected $upgradeStatusType = UpgradeStatus::class;
  protected $upgradeStatusDataType = '';
  
  public $version;

  
  public function setApplianceInfrastructureVersion($applianceInfrastructureVersion)
  {
    $this->applianceInfrastructureVersion = $applianceInfrastructureVersion;
  }
  
  public function getApplianceInfrastructureVersion()
  {
    return $this->applianceInfrastructureVersion;
  }
  
  public function setApplianceSoftwareVersion($applianceSoftwareVersion)
  {
    $this->applianceSoftwareVersion = $applianceSoftwareVersion;
  }
  
  public function getApplianceSoftwareVersion()
  {
    return $this->applianceSoftwareVersion;
  }
  
  public function setAvailableVersions(AvailableUpdates $availableVersions)
  {
    $this->availableVersions = $availableVersions;
  }
  
  public function getAvailableVersions()
  {
    return $this->availableVersions;
  }
  
  public function setBucket($bucket)
  {
    $this->bucket = $bucket;
  }
  
  public function getBucket()
  {
    return $this->bucket;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setError(Status $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRegistrationId($registrationId)
  {
    $this->registrationId = $registrationId;
  }
  
  public function getRegistrationId()
  {
    return $this->registrationId;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStateTime($stateTime)
  {
    $this->stateTime = $stateTime;
  }
  
  public function getStateTime()
  {
    return $this->stateTime;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setUpgradeStatus(UpgradeStatus $upgradeStatus)
  {
    $this->upgradeStatus = $upgradeStatus;
  }
  
  public function getUpgradeStatus()
  {
    return $this->upgradeStatus;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(DatacenterConnector::class, 'Google_Service_VMMigrationService_DatacenterConnector');
