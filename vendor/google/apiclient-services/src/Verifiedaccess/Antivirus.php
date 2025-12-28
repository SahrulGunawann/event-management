<?php


namespace Google\Service\Verifiedaccess;

class Antivirus extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_MISSING = 'MISSING';
  
  public const STATE_DISABLED = 'DISABLED';
  
  public const STATE_ENABLED = 'ENABLED';
  
  public $state;

  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(Antivirus::class, 'Google_Service_Verifiedaccess_Antivirus');
