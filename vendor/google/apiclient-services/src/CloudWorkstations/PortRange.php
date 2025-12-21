<?php


namespace Google\Service\CloudWorkstations;

class PortRange extends \Google\Model
{
  
  public $first;
  
  public $last;

  
  public function setFirst($first)
  {
    $this->first = $first;
  }
  
  public function getFirst()
  {
    return $this->first;
  }
  
  public function setLast($last)
  {
    $this->last = $last;
  }
  
  public function getLast()
  {
    return $this->last;
  }
}


class_alias(PortRange::class, 'Google_Service_CloudWorkstations_PortRange');
