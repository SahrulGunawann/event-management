<?php


namespace Google\Service\Networkconnectivity;

class DestinationEndpoint extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_VALID = 'VALID';
  
  public const STATE_INVALID = 'INVALID';
  
  public $asn;
  
  public $csp;
  
  public $state;
  
  public $updateTime;

  
  public function setAsn($asn)
  {
    $this->asn = $asn;
  }
  
  public function getAsn()
  {
    return $this->asn;
  }
  
  public function setCsp($csp)
  {
    $this->csp = $csp;
  }
  
  public function getCsp()
  {
    return $this->csp;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(DestinationEndpoint::class, 'Google_Service_Networkconnectivity_DestinationEndpoint');
