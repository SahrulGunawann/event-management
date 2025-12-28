<?php


namespace Google\Service\SQLAdmin;

class CloneContext extends \Google\Collection
{
  protected $collection_key = 'databaseNames';
  
  public $allocatedIpRange;
  protected $binLogCoordinatesType = BinLogCoordinates::class;
  protected $binLogCoordinatesDataType = '';
  
  public $databaseNames;
  
  public $destinationInstanceName;
  
  public $kind;
  
  public $pitrTimestampMs;
  
  public $pointInTime;
  
  public $preferredSecondaryZone;
  
  public $preferredZone;
  
  public $sourceInstanceDeletionTime;

  
  public function setAllocatedIpRange($allocatedIpRange)
  {
    $this->allocatedIpRange = $allocatedIpRange;
  }
  
  public function getAllocatedIpRange()
  {
    return $this->allocatedIpRange;
  }
  
  public function setBinLogCoordinates(BinLogCoordinates $binLogCoordinates)
  {
    $this->binLogCoordinates = $binLogCoordinates;
  }
  
  public function getBinLogCoordinates()
  {
    return $this->binLogCoordinates;
  }
  
  public function setDatabaseNames($databaseNames)
  {
    $this->databaseNames = $databaseNames;
  }
  
  public function getDatabaseNames()
  {
    return $this->databaseNames;
  }
  
  public function setDestinationInstanceName($destinationInstanceName)
  {
    $this->destinationInstanceName = $destinationInstanceName;
  }
  
  public function getDestinationInstanceName()
  {
    return $this->destinationInstanceName;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPitrTimestampMs($pitrTimestampMs)
  {
    $this->pitrTimestampMs = $pitrTimestampMs;
  }
  
  public function getPitrTimestampMs()
  {
    return $this->pitrTimestampMs;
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
  
  public function setSourceInstanceDeletionTime($sourceInstanceDeletionTime)
  {
    $this->sourceInstanceDeletionTime = $sourceInstanceDeletionTime;
  }
  
  public function getSourceInstanceDeletionTime()
  {
    return $this->sourceInstanceDeletionTime;
  }
}


class_alias(CloneContext::class, 'Google_Service_SQLAdmin_CloneContext');
