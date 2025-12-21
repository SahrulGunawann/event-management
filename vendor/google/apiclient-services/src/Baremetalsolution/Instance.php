<?php


namespace Google\Service\Baremetalsolution;

class Instance extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PROVISIONING = 'PROVISIONING';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_DELETED = 'DELETED';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_STARTING = 'STARTING';
  
  public const STATE_STOPPING = 'STOPPING';
  
  public const STATE_SHUTDOWN = 'SHUTDOWN';
  
  public const WORKLOAD_PROFILE_WORKLOAD_PROFILE_UNSPECIFIED = 'WORKLOAD_PROFILE_UNSPECIFIED';
  
  public const WORKLOAD_PROFILE_WORKLOAD_PROFILE_GENERIC = 'WORKLOAD_PROFILE_GENERIC';
  
  public const WORKLOAD_PROFILE_WORKLOAD_PROFILE_HANA = 'WORKLOAD_PROFILE_HANA';
  protected $collection_key = 'volumes';
  
  public $createTime;
  
  public $firmwareVersion;
  
  public $hyperthreadingEnabled;
  
  public $id;
  
  public $interactiveSerialConsoleEnabled;
  
  public $kmsKeyVersion;
  
  public $labels;
  protected $logicalInterfacesType = GoogleCloudBaremetalsolutionV2LogicalInterface::class;
  protected $logicalInterfacesDataType = 'array';
  
  public $loginInfo;
  protected $lunsType = Lun::class;
  protected $lunsDataType = 'array';
  
  public $machineType;
  
  public $name;
  
  public $networkTemplate;
  protected $networksType = Network::class;
  protected $networksDataType = 'array';
  
  public $osImage;
  
  public $pod;
  
  public $sshKeys;
  
  public $state;
  
  public $updateTime;
  protected $volumesType = Volume::class;
  protected $volumesDataType = 'array';
  
  public $workloadProfile;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setFirmwareVersion($firmwareVersion)
  {
    $this->firmwareVersion = $firmwareVersion;
  }
  
  public function getFirmwareVersion()
  {
    return $this->firmwareVersion;
  }
  
  public function setHyperthreadingEnabled($hyperthreadingEnabled)
  {
    $this->hyperthreadingEnabled = $hyperthreadingEnabled;
  }
  
  public function getHyperthreadingEnabled()
  {
    return $this->hyperthreadingEnabled;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInteractiveSerialConsoleEnabled($interactiveSerialConsoleEnabled)
  {
    $this->interactiveSerialConsoleEnabled = $interactiveSerialConsoleEnabled;
  }
  
  public function getInteractiveSerialConsoleEnabled()
  {
    return $this->interactiveSerialConsoleEnabled;
  }
  
  public function setKmsKeyVersion($kmsKeyVersion)
  {
    $this->kmsKeyVersion = $kmsKeyVersion;
  }
  
  public function getKmsKeyVersion()
  {
    return $this->kmsKeyVersion;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLogicalInterfaces($logicalInterfaces)
  {
    $this->logicalInterfaces = $logicalInterfaces;
  }
  
  public function getLogicalInterfaces()
  {
    return $this->logicalInterfaces;
  }
  
  public function setLoginInfo($loginInfo)
  {
    $this->loginInfo = $loginInfo;
  }
  
  public function getLoginInfo()
  {
    return $this->loginInfo;
  }
  
  public function setLuns($luns)
  {
    $this->luns = $luns;
  }
  
  public function getLuns()
  {
    return $this->luns;
  }
  
  public function setMachineType($machineType)
  {
    $this->machineType = $machineType;
  }
  
  public function getMachineType()
  {
    return $this->machineType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetworkTemplate($networkTemplate)
  {
    $this->networkTemplate = $networkTemplate;
  }
  
  public function getNetworkTemplate()
  {
    return $this->networkTemplate;
  }
  
  public function setNetworks($networks)
  {
    $this->networks = $networks;
  }
  
  public function getNetworks()
  {
    return $this->networks;
  }
  
  public function setOsImage($osImage)
  {
    $this->osImage = $osImage;
  }
  
  public function getOsImage()
  {
    return $this->osImage;
  }
  
  public function setPod($pod)
  {
    $this->pod = $pod;
  }
  
  public function getPod()
  {
    return $this->pod;
  }
  
  public function setSshKeys($sshKeys)
  {
    $this->sshKeys = $sshKeys;
  }
  
  public function getSshKeys()
  {
    return $this->sshKeys;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setVolumes($volumes)
  {
    $this->volumes = $volumes;
  }
  
  public function getVolumes()
  {
    return $this->volumes;
  }
  
  public function setWorkloadProfile($workloadProfile)
  {
    $this->workloadProfile = $workloadProfile;
  }
  
  public function getWorkloadProfile()
  {
    return $this->workloadProfile;
  }
}


class_alias(Instance::class, 'Google_Service_Baremetalsolution_Instance');
