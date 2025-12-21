<?php


namespace Google\Service\PubsubLite;

class Reservation extends \Google\Model
{
  
  public $name;
  
  public $throughputCapacity;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setThroughputCapacity($throughputCapacity)
  {
    $this->throughputCapacity = $throughputCapacity;
  }
  
  public function getThroughputCapacity()
  {
    return $this->throughputCapacity;
  }
}


class_alias(Reservation::class, 'Google_Service_PubsubLite_Reservation');
