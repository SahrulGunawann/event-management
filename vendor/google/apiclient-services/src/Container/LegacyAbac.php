<?php


namespace Google\Service\Container;

class LegacyAbac extends \Google\Model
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


class_alias(LegacyAbac::class, 'Google_Service_Container_LegacyAbac');
