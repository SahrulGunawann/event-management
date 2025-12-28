<?php


namespace Google\Service\VMMigrationService;

class MachineImageTargetDetails extends \Google\Collection
{
  protected $collection_key = 'tags';
  
  public $additionalLicenses;
  
  public $description;
  protected $encryptionType = Encryption::class;
  protected $encryptionDataType = '';
  
  public $labels;
  
  public $machineImageName;
  protected $machineImageParametersOverridesType = MachineImageParametersOverrides::class;
  protected $machineImageParametersOverridesDataType = '';
  protected $networkInterfacesType = NetworkInterface::class;
  protected $networkInterfacesDataType = 'array';
  protected $osAdaptationParametersType = ImageImportOsAdaptationParameters::class;
  protected $osAdaptationParametersDataType = '';
  protected $serviceAccountType = ServiceAccount::class;
  protected $serviceAccountDataType = '';
  protected $shieldedInstanceConfigType = ShieldedInstanceConfig::class;
  protected $shieldedInstanceConfigDataType = '';
  
  public $singleRegionStorage;
  protected $skipOsAdaptationType = SkipOsAdaptation::class;
  protected $skipOsAdaptationDataType = '';
  
  public $tags;
  
  public $targetProject;

  
  public function setAdditionalLicenses($additionalLicenses)
  {
    $this->additionalLicenses = $additionalLicenses;
  }
  
  public function getAdditionalLicenses()
  {
    return $this->additionalLicenses;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEncryption(Encryption $encryption)
  {
    $this->encryption = $encryption;
  }
  
  public function getEncryption()
  {
    return $this->encryption;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMachineImageName($machineImageName)
  {
    $this->machineImageName = $machineImageName;
  }
  
  public function getMachineImageName()
  {
    return $this->machineImageName;
  }
  
  public function setMachineImageParametersOverrides(MachineImageParametersOverrides $machineImageParametersOverrides)
  {
    $this->machineImageParametersOverrides = $machineImageParametersOverrides;
  }
  
  public function getMachineImageParametersOverrides()
  {
    return $this->machineImageParametersOverrides;
  }
  
  public function setNetworkInterfaces($networkInterfaces)
  {
    $this->networkInterfaces = $networkInterfaces;
  }
  
  public function getNetworkInterfaces()
  {
    return $this->networkInterfaces;
  }
  
  public function setOsAdaptationParameters(ImageImportOsAdaptationParameters $osAdaptationParameters)
  {
    $this->osAdaptationParameters = $osAdaptationParameters;
  }
  
  public function getOsAdaptationParameters()
  {
    return $this->osAdaptationParameters;
  }
  
  public function setServiceAccount(ServiceAccount $serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setShieldedInstanceConfig(ShieldedInstanceConfig $shieldedInstanceConfig)
  {
    $this->shieldedInstanceConfig = $shieldedInstanceConfig;
  }
  
  public function getShieldedInstanceConfig()
  {
    return $this->shieldedInstanceConfig;
  }
  
  public function setSingleRegionStorage($singleRegionStorage)
  {
    $this->singleRegionStorage = $singleRegionStorage;
  }
  
  public function getSingleRegionStorage()
  {
    return $this->singleRegionStorage;
  }
  
  public function setSkipOsAdaptation(SkipOsAdaptation $skipOsAdaptation)
  {
    $this->skipOsAdaptation = $skipOsAdaptation;
  }
  
  public function getSkipOsAdaptation()
  {
    return $this->skipOsAdaptation;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
  
  public function setTargetProject($targetProject)
  {
    $this->targetProject = $targetProject;
  }
  
  public function getTargetProject()
  {
    return $this->targetProject;
  }
}


class_alias(MachineImageTargetDetails::class, 'Google_Service_VMMigrationService_MachineImageTargetDetails');
