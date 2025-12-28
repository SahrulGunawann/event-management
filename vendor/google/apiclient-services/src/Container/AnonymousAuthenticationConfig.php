<?php


namespace Google\Service\Container;

class AnonymousAuthenticationConfig extends \Google\Model
{
  
  public const MODE_MODE_UNSPECIFIED = 'MODE_UNSPECIFIED';
  
  public const MODE_ENABLED = 'ENABLED';
  
  public const MODE_LIMITED = 'LIMITED';
  
  public $mode;

  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
}


class_alias(AnonymousAuthenticationConfig::class, 'Google_Service_Container_AnonymousAuthenticationConfig');
