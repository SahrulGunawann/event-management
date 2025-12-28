<?php


namespace Google\Service\CCAIPlatform;

class BasicAuthConfig extends \Google\Model
{
  
  public $enabled;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
}


class_alias(BasicAuthConfig::class, 'Google_Service_CCAIPlatform_BasicAuthConfig');
