<?php


namespace Google\Service\Compute;

class InterconnectMacsecConfigPreSharedKey extends \Google\Model
{
  
  public $cak;
  
  public $ckn;
  
  public $name;
  
  public $startTime;

  
  public function setCak($cak)
  {
    $this->cak = $cak;
  }
  
  public function getCak()
  {
    return $this->cak;
  }
  
  public function setCkn($ckn)
  {
    $this->ckn = $ckn;
  }
  
  public function getCkn()
  {
    return $this->ckn;
  }
  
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


class_alias(InterconnectMacsecConfigPreSharedKey::class, 'Google_Service_Compute_InterconnectMacsecConfigPreSharedKey');
