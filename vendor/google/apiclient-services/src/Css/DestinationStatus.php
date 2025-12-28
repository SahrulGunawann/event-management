<?php


namespace Google\Service\Css;

class DestinationStatus extends \Google\Collection
{
  protected $collection_key = 'pendingCountries';
  
  public $approvedCountries;
  
  public $destination;
  
  public $disapprovedCountries;
  
  public $pendingCountries;

  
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
}


class_alias(DestinationStatus::class, 'Google_Service_Css_DestinationStatus');
