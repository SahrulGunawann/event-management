<?php


namespace Google\Service\AIPlatformNotebooks;

class VirtualMachineConfig extends \Google\Collection
{
  protected $collection_key = 'tags';
  protected $acceleratorConfigType = RuntimeAcceleratorConfig::class;
  protected $acceleratorConfigDataType = '';
  public $acceleratorConfig;
  protected $bootImageType = BootImage::class;
  protected $bootImageDataType = '';
  public $bootImage;
  protected $containerImagesType = ContainerImage::class;
  protected $containerImagesDataType = 'array';
  public $containerImages = [];
  protected $dataDiskType = LocalDisk::class;
  protected $dataDiskDataType = '';
  public $dataDisk;
  protected $encryptionConfigType = EncryptionConfig::class;
  protected $encryptionConfigDataType = '';
  public $encryptionConfig;
  
  public $guestAttributes = [];
  
  public $internalIpOnly;
  
  public $labels = [];
  
  public $machineType;
  
  public $metadata = [];
  
  public $network;
  
  public $nicType;
  
  public $reservedIpRange;
  protected $shieldedInstanceConfigType = RuntimeShieldedInstanceConfig::class;
  protected $shieldedInstanceConfigDataType = '';
  public $shieldedInstanceConfig;
  
  public $subnet;
  
  public $tags = [];
  
  public $zone;

  
  public function setAcceleratorConfig(RuntimeAcceleratorConfig $acceleratorConfig)
  {
    $this->acceleratorConfig = $acceleratorConfig;
  }
  
  public function getAcceleratorConfig()
  {
    return $this->acceleratorConfig;
  }
  
  public function setBootImage(BootImage $bootImage)
  {
    $this->bootImage = $bootImage;
  }
  
  public function getBootImage()
  {
    return $this->bootImage;
  }
  
  public function setContainerImages($containerImages)
  {
    $this->containerImages = $containerImages;
  }
  
  public function getContainerImages()
  {
    return $this->containerImages;
  }
  
  public function setDataDisk(LocalDisk $dataDisk)
  {
    $this->dataDisk = $dataDisk;
  }
  
  public function getDataDisk()
  {
    return $this->dataDisk;
  }
  
  public function setEncryptionConfig(EncryptionConfig $encryptionConfig)
  {
    $this->encryptionConfig = $encryptionConfig;
  }
  
  public function getEncryptionConfig()
  {
    return $this->encryptionConfig;
  }
  
  public function setGuestAttributes($guestAttributes)
  {
    $this->guestAttributes = $guestAttributes;
  }
  
  public function getGuestAttributes()
  {
    return $this->guestAttributes;
  }
  
  public function setInternalIpOnly($internalIpOnly)
  {
    $this->internalIpOnly = $internalIpOnly;
  }
  
  public function getInternalIpOnly()
  {
    return $this->internalIpOnly;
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
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setNicType($nicType)
  {
    $this->nicType = $nicType;
  }
  
  public function getNicType()
  {
    return $this->nicType;
  }
  
  public function setReservedIpRange($reservedIpRange)
  {
    $this->reservedIpRange = $reservedIpRange;
  }
  
  public function getReservedIpRange()
  {
    return $this->reservedIpRange;
  }
  
  public function setShieldedInstanceConfig(RuntimeShieldedInstanceConfig $shieldedInstanceConfig)
  {
    $this->shieldedInstanceConfig = $shieldedInstanceConfig;
  }
  
  public function getShieldedInstanceConfig()
  {
    return $this->shieldedInstanceConfig;
  }
  
  public function setSubnet($subnet)
  {
    $this->subnet = $subnet;
  }
  
  public function getSubnet()
  {
    return $this->subnet;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(VirtualMachineConfig::class, 'Google_Service_AIPlatformNotebooks_VirtualMachineConfig');
