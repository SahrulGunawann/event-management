<?php


namespace Google\Service\AIPlatformNotebooks;

class Disk extends \Google\Collection
{
  protected $collection_key = 'licenses';
  
  public $autoDelete;
  
  public $boot;
  
  public $deviceName;
  
  public $diskSizeGb;
  protected $guestOsFeaturesType = GuestOsFeature::class;
  protected $guestOsFeaturesDataType = 'array';
  public $guestOsFeatures = [];
  
  public $index;
  
  public $interface;
  
  public $kind;
  
  public $licenses = [];
  
  public $mode;
  
  public $source;
  
  public $type;

  
  public function setAutoDelete($autoDelete)
  {
    $this->autoDelete = $autoDelete;
  }
  
  public function getAutoDelete()
  {
    return $this->autoDelete;
  }
  
  public function setBoot($boot)
  {
    $this->boot = $boot;
  }
  
  public function getBoot()
  {
    return $this->boot;
  }
  
  public function setDeviceName($deviceName)
  {
    $this->deviceName = $deviceName;
  }
  
  public function getDeviceName()
  {
    return $this->deviceName;
  }
  
  public function setDiskSizeGb($diskSizeGb)
  {
    $this->diskSizeGb = $diskSizeGb;
  }
  
  public function getDiskSizeGb()
  {
    return $this->diskSizeGb;
  }
  
  public function setGuestOsFeatures($guestOsFeatures)
  {
    $this->guestOsFeatures = $guestOsFeatures;
  }
  
  public function getGuestOsFeatures()
  {
    return $this->guestOsFeatures;
  }
  
  public function setIndex($index)
  {
    $this->index = $index;
  }
  
  public function getIndex()
  {
    return $this->index;
  }
  
  public function setInterface($interface)
  {
    $this->interface = $interface;
  }
  
  public function getInterface()
  {
    return $this->interface;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLicenses($licenses)
  {
    $this->licenses = $licenses;
  }
  
  public function getLicenses()
  {
    return $this->licenses;
  }
  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(Disk::class, 'Google_Service_AIPlatformNotebooks_Disk');
