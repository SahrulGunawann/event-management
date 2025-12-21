<?php


namespace Google\Service\VMMigrationService;

class DisksMigrationVmTargetDefaults extends \Google\Collection
{
  protected $collection_key = 'networkTags';
  
  public $additionalLicenses;
  protected $bootDiskDefaultsType = BootDiskDefaults::class;
  protected $bootDiskDefaultsDataType = '';
  protected $computeSchedulingType = ComputeScheduling::class;
  protected $computeSchedulingDataType = '';
  
  public $enableIntegrityMonitoring;
  
  public $enableVtpm;
  protected $encryptionType = Encryption::class;
  protected $encryptionDataType = '';
  
  public $hostname;
  
  public $labels;
  
  public $machineType;
  
  public $machineTypeSeries;
  
  public $metadata;
  protected $networkInterfacesType = NetworkInterface::class;
  protected $networkInterfacesDataType = 'array';
  
  public $networkTags;
  
  public $secureBoot;
  
  public $serviceAccount;
  
  public $vmName;

  
  public function setAdditionalLicenses($additionalLicenses)
  {
    $this->additionalLicenses = $additionalLicenses;
  }
  
  public function getAdditionalLicenses()
  {
    return $this->additionalLicenses;
  }
  
  public function setBootDiskDefaults(BootDiskDefaults $bootDiskDefaults)
  {
    $this->bootDiskDefaults = $bootDiskDefaults;
  }
  
  public function getBootDiskDefaults()
  {
    return $this->bootDiskDefaults;
  }
  
  public function setComputeScheduling(ComputeScheduling $computeScheduling)
  {
    $this->computeScheduling = $computeScheduling;
  }
  
  public function getComputeScheduling()
  {
    return $this->computeScheduling;
  }
  
  public function setEnableIntegrityMonitoring($enableIntegrityMonitoring)
  {
    $this->enableIntegrityMonitoring = $enableIntegrityMonitoring;
  }
  
  public function getEnableIntegrityMonitoring()
  {
    return $this->enableIntegrityMonitoring;
  }
  
  public function setEnableVtpm($enableVtpm)
  {
    $this->enableVtpm = $enableVtpm;
  }
  
  public function getEnableVtpm()
  {
    return $this->enableVtpm;
  }
  
  public function setEncryption(Encryption $encryption)
  {
    $this->encryption = $encryption;
  }
  
  public function getEncryption()
  {
    return $this->encryption;
  }
  
  public function setHostname($hostname)
  {
    $this->hostname = $hostname;
  }
  
  public function getHostname()
  {
    return $this->hostname;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMachineType($machineType)
  {
    $this->machineType = $machineType;
  }
  
  public function getMachineType()
  {
    return $this->machineType;
  }
  
  public function setMachineTypeSeries($machineTypeSeries)
  {
    $this->machineTypeSeries = $machineTypeSeries;
  }
  
  public function getMachineTypeSeries()
  {
    return $this->machineTypeSeries;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setNetworkInterfaces($networkInterfaces)
  {
    $this->networkInterfaces = $networkInterfaces;
  }
  
  public function getNetworkInterfaces()
  {
    return $this->networkInterfaces;
  }
  
  public function setNetworkTags($networkTags)
  {
    $this->networkTags = $networkTags;
  }
  
  public function getNetworkTags()
  {
    return $this->networkTags;
  }
  
  public function setSecureBoot($secureBoot)
  {
    $this->secureBoot = $secureBoot;
  }
  
  public function getSecureBoot()
  {
    return $this->secureBoot;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setVmName($vmName)
  {
    $this->vmName = $vmName;
  }
  
  public function getVmName()
  {
    return $this->vmName;
  }
}


class_alias(DisksMigrationVmTargetDefaults::class, 'Google_Service_VMMigrationService_DisksMigrationVmTargetDefaults');
