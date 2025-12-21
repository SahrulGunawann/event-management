<?php


namespace Google\Service\SQLAdmin;

class PointInTimeRestoreContext extends \Google\Model
{
  
  public $allocatedIpRange;
  
  public $datasource;
  
  public $pointInTime;
  
  public $preferredSecondaryZone;
  
  public $preferredZone;
  
  public $privateNetwork;
  
  public $targetInstance;

  
  public function setAllocatedIpRange($allocatedIpRange)
  {
    $this->allocatedIpRange = $allocatedIpRange;
  }
  
  public function getAllocatedIpRange()
  {
    return $this->allocatedIpRange;
  }
  
  public function setDatasource($datasource)
  {
    $this->datasource = $datasource;
  }
  
  public function getDatasource()
  {
    return $this->datasource;
  }
  
  public function setPointInTime($pointInTime)
  {
    $this->pointInTime = $pointInTime;
  }
  
  public function getPointInTime()
  {
    return $this->pointInTime;
  }
  
  public function setPreferredSecondaryZone($preferredSecondaryZone)
  {
    $this->preferredSecondaryZone = $preferredSecondaryZone;
  }
  
  public function getPreferredSecondaryZone()
  {
    return $this->preferredSecondaryZone;
  }
  
  public function setPreferredZone($preferredZone)
  {
    $this->preferredZone = $preferredZone;
  }
  
  public function getPreferredZone()
  {
    return $this->preferredZone;
  }
  
  public function setPrivateNetwork($privateNetwork)
  {
    $this->privateNetwork = $privateNetwork;
  }
  
  public function getPrivateNetwork()
  {
    return $this->privateNetwork;
  }
  
  public function setTargetInstance($targetInstance)
  {
    $this->targetInstance = $targetInstance;
  }
  
  public function getTargetInstance()
  {
    return $this->targetInstance;
  }
}


class_alias(PointInTimeRestoreContext::class, 'Google_Service_SQLAdmin_PointInTimeRestoreContext');
