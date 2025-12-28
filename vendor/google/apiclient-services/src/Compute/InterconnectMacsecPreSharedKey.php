<?php


namespace Google\Service\Compute;

class InterconnectMacsecPreSharedKey extends \Google\Model
{
  
  public $name;
  
  public $startTime;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(InterconnectMacsecPreSharedKey::class, 'Google_Service_Compute_InterconnectMacsecPreSharedKey');
