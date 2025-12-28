<?php


namespace Google\Service\Compute;

class ReservationSubBlock extends \Google\Model
{
  
  public const STATUS_CREATING = 'CREATING';
  
  public const STATUS_DELETING = 'DELETING';
  public const STATUS_INVALID = 'INVALID';
  
  public const STATUS_READY = 'READY';
  protected $acceleratorTopologiesInfoType = AcceleratorTopologiesInfo::class;
  protected $acceleratorTopologiesInfoDataType = '';
  
  public $count;
  
  public $creationTimestamp;
  protected $healthInfoType = ReservationSubBlockHealthInfo::class;
  protected $healthInfoDataType = '';
  
  public $id;
  
  public $inUseCount;
  
  public $kind;
  
  public $name;
  protected $physicalTopologyType = ReservationSubBlockPhysicalTopology::class;
  protected $physicalTopologyDataType = '';
  protected $reservationSubBlockMaintenanceType = GroupMaintenanceInfo::class;
  protected $reservationSubBlockMaintenanceDataType = '';
  
  public $selfLink;
  
  public $selfLinkWithId;
  
  public $status;
  
  public $zone;

  
  public function setAcceleratorTopologiesInfo(AcceleratorTopologiesInfo $acceleratorTopologiesInfo)
  {
    $this->acceleratorTopologiesInfo = $acceleratorTopologiesInfo;
  }
  
  public function getAcceleratorTopologiesInfo()
  {
    return $this->acceleratorTopologiesInfo;
  }
  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setCreationTimestamp($creationTimestamp)
  {
    $this->creationTimestamp = $creationTimestamp;
  }
  
  public function getCreationTimestamp()
  {
    return $this->creationTimestamp;
  }
  
  public function setHealthInfo(ReservationSubBlockHealthInfo $healthInfo)
  {
    $this->healthInfo = $healthInfo;
  }
  
  public function getHealthInfo()
  {
    return $this->healthInfo;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInUseCount($inUseCount)
  {
    $this->inUseCount = $inUseCount;
  }
  
  public function getInUseCount()
  {
    return $this->inUseCount;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPhysicalTopology(ReservationSubBlockPhysicalTopology $physicalTopology)
  {
    $this->physicalTopology = $physicalTopology;
  }
  
  public function getPhysicalTopology()
  {
    return $this->physicalTopology;
  }
  
  public function setReservationSubBlockMaintenance(GroupMaintenanceInfo $reservationSubBlockMaintenance)
  {
    $this->reservationSubBlockMaintenance = $reservationSubBlockMaintenance;
  }
  
  public function getReservationSubBlockMaintenance()
  {
    return $this->reservationSubBlockMaintenance;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setSelfLinkWithId($selfLinkWithId)
  {
    $this->selfLinkWithId = $selfLinkWithId;
  }
  
  public function getSelfLinkWithId()
  {
    return $this->selfLinkWithId;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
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


class_alias(ReservationSubBlock::class, 'Google_Service_Compute_ReservationSubBlock');
