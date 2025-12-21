<?php


namespace Google\Service\Compute;

class GlobalAddressesMoveRequest extends \Google\Model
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


class_alias(GlobalAddressesMoveRequest::class, 'Google_Service_Compute_GlobalAddressesMoveRequest');
