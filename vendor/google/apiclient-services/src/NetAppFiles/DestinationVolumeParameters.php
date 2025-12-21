<?php


namespace Google\Service\NetAppFiles;

class DestinationVolumeParameters extends \Google\Model
{
  
  public $description;
  
  public $shareName;
  
  public $storagePool;
  protected $tieringPolicyType = TieringPolicy::class;
  protected $tieringPolicyDataType = '';
  
  public $volumeId;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setShareName($shareName)
  {
    $this->shareName = $shareName;
  }
  
  public function getShareName()
  {
    return $this->shareName;
  }
  
  public function setStoragePool($storagePool)
  {
    $this->storagePool = $storagePool;
  }
  
  public function getStoragePool()
  {
    return $this->storagePool;
  }
  
  public function setTieringPolicy(TieringPolicy $tieringPolicy)
  {
    $this->tieringPolicy = $tieringPolicy;
  }
  
  public function getTieringPolicy()
  {
    return $this->tieringPolicy;
  }
  
  public function setVolumeId($volumeId)
  {
    $this->volumeId = $volumeId;
  }
  
  public function getVolumeId()
  {
    return $this->volumeId;
  }
}


class_alias(DestinationVolumeParameters::class, 'Google_Service_NetAppFiles_DestinationVolumeParameters');
