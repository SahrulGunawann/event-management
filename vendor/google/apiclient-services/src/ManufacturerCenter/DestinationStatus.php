<?php


namespace Google\Service\ManufacturerCenter;

class DestinationStatus extends \Google\Collection
{
  
  public const STATUS_UNKNOWN = 'UNKNOWN';
  
  public const STATUS_ACTIVE = 'ACTIVE';
  
  public const STATUS_PENDING = 'PENDING';
  
  public const STATUS_DISAPPROVED = 'DISAPPROVED';
  protected $collection_key = 'pendingCountries';
  
  public $approvedCountries;
  
  public $destination;
  
  public $disapprovedCountries;
  
  public $pendingCountries;
  
  public $status;

  
  public function setApprovedCountries($approvedCountries)
  {
    $this->approvedCountries = $approvedCountries;
  }
  
  public function getApprovedCountries()
  {
    return $this->approvedCountries;
  }
  
  public function setDestination($destination)
  {
    $this->destination = $destination;
  }
  
  public function getDestination()
  {
    return $this->destination;
  }
  
  public function setDisapprovedCountries($disapprovedCountries)
  {
    $this->disapprovedCountries = $disapprovedCountries;
  }
  
  public function getDisapprovedCountries()
  {
    return $this->disapprovedCountries;
  }
  
  public function setPendingCountries($pendingCountries)
  {
    $this->pendingCountries = $pendingCountries;
  }
  
  public function getPendingCountries()
  {
    return $this->pendingCountries;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(DestinationStatus::class, 'Google_Service_ManufacturerCenter_DestinationStatus');
