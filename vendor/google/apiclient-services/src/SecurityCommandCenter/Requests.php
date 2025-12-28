<?php


namespace Google\Service\SecurityCommandCenter;

class Requests extends \Google\Model
{
  
  public $longTermAllowed;
  
  public $longTermDenied;
  
  public $ratio;
  
  public $shortTermAllowed;

  
  public function setLongTermAllowed($longTermAllowed)
  {
    $this->longTermAllowed = $longTermAllowed;
  }
  
  public function getLongTermAllowed()
  {
    return $this->longTermAllowed;
  }
  
  public function setLongTermDenied($longTermDenied)
  {
    $this->longTermDenied = $longTermDenied;
  }
  
  public function getLongTermDenied()
  {
    return $this->longTermDenied;
  }
  public function setRatio($ratio)
  {
    $this->ratio = $ratio;
  }
  public function getRatio()
  {
    return $this->ratio;
  }
  
  public function setShortTermAllowed($shortTermAllowed)
  {
    $this->shortTermAllowed = $shortTermAllowed;
  }
  
  public function getShortTermAllowed()
  {
    return $this->shortTermAllowed;
  }
}


class_alias(Requests::class, 'Google_Service_SecurityCommandCenter_Requests');
