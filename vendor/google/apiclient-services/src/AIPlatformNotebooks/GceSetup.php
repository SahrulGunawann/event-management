<?php


namespace Google\Service\AIPlatformNotebooks;

class GceSetup extends \Google\Collection
{
  protected $collection_key = 'tags';
  protected $acceleratorConfigsType = AcceleratorConfig::class;
  protected $acceleratorConfigsDataType = 'array';
  protected $bootDiskType = BootDisk::class;
  protected $bootDiskDataType = '';
  protected $confidentialInstanceConfigType = ConfidentialInstanceConfig::class;
  protected $confidentialInstanceConfigDataType = '';
  protected $containerImageType = ContainerImage::class;
  protected $containerImageDataType = '';
  protected $dataDisksType = DataDisk::class;
  protected $dataDisksDataType = 'array';
  
  public $disablePublicIp;
  
  public $enableIpForwarding;
  protected $gpuDriverConfigType = GPUDriverConfig::class;
  protected $gpuDriverConfigDataType = '';
  
  public $instanceId;
  
  public $machineType;
  
  public $metadata;
  
  public $minCpuPlatform;
  protected $networkInterfacesType = NetworkInterface::class;
  protected $networkInterfacesDataType = 'array';
  protected $reservationAffinityType = ReservationAffinity::class;
  protected $reservationAffinityDataType = '';
  protected $serviceAccountsType = ServiceAccount::class;
  protected $serviceAccountsDataType = 'array';
  protected $shieldedInstanceConfigType = ShieldedInstanceConfig::class;
  protected $shieldedInstanceConfigDataType = '';
  
  public $tags;
  protected $vmImageType = VmImage::class;
  protected $vmImageDataType = '';

  
  public function setAcceleratorConfigs($acceleratorConfigs)
  {
    $this->acceleratorConfigs = $acceleratorConfigs;
  }
  
  public function getAcceleratorConfigs()
  {
    return $this->acceleratorConfigs;
  }
  
  public function setBootDisk(BootDisk $bootDisk)
  {
    $this->bootDisk = $bootDisk;
  }
  
  public function getBootDisk()
  {
    return $this->bootDisk;
  }
  
  public function setConfidentialInstanceConfig(ConfidentialInstanceConfig $confidentialInstanceConfig)
  {
    $this->confidentialInstanceConfig = $confidentialInstanceConfig;
  }
  
  public function getConfidentialInstanceConfig()
  {
    return $this->confidentialInstanceConfig;
  }
  
  public function setContainerImage(ContainerImage $containerImage)
  {
    $this->containerImage = $containerImage;
  }
  
  public function getContainerImage()
  {
    return $this->containerImage;
  }
  
  public function setDataDisks($dataDisks)
  {
    $this->dataDisks = $dataDisks;
  }
  
  public function getDataDisks()
  {
    return $this->dataDisks;
  }
  
  public function setDisablePublicIp($disablePublicIp)
  {
    $this->disablePublicIp = $disablePublicIp;
  }
  
  public function getDisablePublicIp()
  {
    return $this->disablePublicIp;
  }
  
  public function setEnableIpForwarding($enableIpForwarding)
  {
    $this->enableIpForwarding = $enableIpForwarding;
  }
  
  public function getEnableIpForwarding()
  {
    return $this->enableIpForwarding;
  }
  
  public function setGpuDriverConfig(GPUDriverConfig $gpuDriverConfig)
  {
    $this->gpuDriverConfig = $gpuDriverConfig;
  }
  
  public function getGpuDriverConfig()
  {
    return $this->gpuDriverConfig;
  }
  
  public function setInstanceId($instanceId)
  {
    $this->instanceId = $instanceId;
  }
  
  public function getInstanceId()
  {
    return $this->instanceId;
  }
  
  public function setMachineType($machineType)
  {
    $this->machineType = $machineType;
  }
  
  public function getMachineType()
  {
    return $this->machineType;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setMinCpuPlatform($minCpuPlatform)
  {
    $this->minCpuPlatform = $minCpuPlatform;
  }
  
  public function getMinCpuPlatform()
  {
    return $this->minCpuPlatform;
  }
  
  public function setNetworkInterfaces($networkInterfaces)
  {
    $this->networkInterfaces = $networkInterfaces;
  }
  
  public function getNetworkInterfaces()
  {
    return $this->networkInterfaces;
  }
  
  public function setReservationAffinity(ReservationAffinity $reservationAffinity)
  {
    $this->reservationAffinity = $reservationAffinity;
  }
  
  public function getReservationAffinity()
  {
    return $this->reservationAffinity;
  }
  
  public function setServiceAccounts($serviceAccounts)
  {
    $this->serviceAccounts = $serviceAccounts;
  }
  
  public function getServiceAccounts()
  {
    return $this->serviceAccounts;
  }
  
  public function setShieldedInstanceConfig(ShieldedInstanceConfig $shieldedInstanceConfig)
  {
    $this->shieldedInstanceConfig = $shieldedInstanceConfig;
  }
  
  public function getShieldedInstanceConfig()
  {
    return $this->shieldedInstanceConfig;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
  
  public function setVmImage(VmImage $vmImage)
  {
    $this->vmImage = $vmImage;
  }
  
  public function getVmImage()
  {
    return $this->vmImage;
  }
}


class_alias(GceSetup::class, 'Google_Service_AIPlatformNotebooks_GceSetup');
