<?php


namespace Google\Service\Compute;

class PreservedState extends \Google\Model
{
  protected $disksType = PreservedStatePreservedDisk::class;
  protected $disksDataType = 'map';
  protected $externalIPsType = PreservedStatePreservedNetworkIp::class;
  protected $externalIPsDataType = 'map';
  protected $internalIPsType = PreservedStatePreservedNetworkIp::class;
  protected $internalIPsDataType = 'map';
  
  public $metadata;

  
  public function setDisks($disks)
  {
    $this->disks = $disks;
  }
  
  public function getDisks()
  {
    return $this->disks;
  }
  
  public function setExternalIPs($externalIPs)
  {
    $this->externalIPs = $externalIPs;
  }
  
  public function getExternalIPs()
  {
    return $this->externalIPs;
  }
  
  public function setInternalIPs($internalIPs)
  {
    $this->internalIPs = $internalIPs;
  }
  
  public function getInternalIPs()
  {
    return $this->internalIPs;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
}


class_alias(PreservedState::class, 'Google_Service_Compute_PreservedState');
