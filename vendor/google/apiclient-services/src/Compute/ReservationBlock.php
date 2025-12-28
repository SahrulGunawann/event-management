<?php


namespace Google\Service\Compute;

class ReservationBlock extends \Google\Model
{
  
  public const STATUS_CREATING = 'CREATING';
  
  public const STATUS_DELETING = 'DELETING';
  public const STATUS_INVALID = 'INVALID';
  
  public const STATUS_READY = 'READY';
  
  public $count;
  
  public $creationTimestamp;
  protected $healthInfoType = ReservationBlockHealthInfo::class;
  protected $healthInfoDataType = '';
  
  public $id;
  
  public $inUseCount;
  
  public $kind;
  
  public $name;
  protected $physicalTopologyType = ReservationBlockPhysicalTopology::class;
  protected $physicalTopologyDataType = '';
  protected $reservationMaintenanceType = GroupMaintenanceInfo::class;
  protected $reservationMaintenanceDataType = '';
  
  public $reservationSubBlockCount;
  
  public $reservationSubBlockInUseCount;
  
  public $selfLink;
  
  public $selfLinkWithId;
  
  public $status;
  
  public $zone;

  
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
  
  public function setHealthInfo(ReservationBlockHealthInfo $healthInfo)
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
  
  public function setPhysicalTopology(ReservationBlockPhysicalTopology $physicalTopology)
  {
    $this->physicalTopology = $physicalTopology;
  }
  
  public function getPhysicalTopology()
  {
    return $this->physicalTopology;
  }
  
  public function setReservationMaintenance(GroupMaintenanceInfo $reservationMaintenance)
  {
    $this->reservationMaintenance = $reservationMaintenance;
  }
  
  public function getReservationMaintenance()
  {
    return $this->reservationMaintenance;
  }
  
  public function setReservationSubBlockCount($reservationSubBlockCount)
  {
    $this->reservationSubBlockCount = $reservationSubBlockCount;
  }
  
  public function getReservationSubBlockCount()
  {
    return $this->reservationSubBlockCount;
  }
  
  public function setReservationSubBlockInUseCount($reservationSubBlockInUseCount)
  {
    $this->reservationSubBlockInUseCount = $reservationSubBlockInUseCount;
  }
  
  public function getReservationSubBlockInUseCount()
  {
    return $this->reservationSubBlockInUseCount;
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


class_alias(ReservationBlock::class, 'Google_Service_Compute_ReservationBlock');
