<?php


namespace Google\Service\Compute;

class RegionAddressesMoveRequest extends \Google\Model
{
  
  public $description;
  
  public $destinationAddress;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDestinationAddress($destinationAddress)
  {
    $this->destinationAddress = $destinationAddress;
  }
  
  public function getDestinationAddress()
  {
    return $this->destinationAddress;
  }
}


class_alias(RegionAddressesMoveRequest::class, 'Google_Service_Compute_RegionAddressesMoveRequest');
