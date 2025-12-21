<?php


namespace Google\Service\ShoppingContent;

class ProductStatusDestinationStatus extends \Google\Collection
{
  protected $collection_key = 'pendingCountries';
  
  public $approvedCountries;
  
  public $channel;
  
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
  
  public function setChannel($channel)
  {
    $this->channel = $channel;
  }
  
  public function getChannel()
  {
    return $this->channel;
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


class_alias(ProductStatusDestinationStatus::class, 'Google_Service_ShoppingContent_ProductStatusDestinationStatus');
