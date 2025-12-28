<?php


namespace Google\Service\Baremetalsolution;

class NetworkAddressReservation extends \Google\Model
{
  
  public $endAddress;
  
  public $note;
  
  public $startAddress;

  
  public function setEndAddress($endAddress)
  {
    $this->endAddress = $endAddress;
  }
  
  public function getEndAddress()
  {
    return $this->endAddress;
  }
  
  public function setNote($note)
  {
    $this->note = $note;
  }
  
  public function getNote()
  {
    return $this->note;
  }
  
  public function setStartAddress($startAddress)
  {
    $this->startAddress = $startAddress;
  }
  
  public function getStartAddress()
  {
    return $this->startAddress;
  }
}


class_alias(NetworkAddressReservation::class, 'Google_Service_Baremetalsolution_NetworkAddressReservation');
