<?php


namespace Google\Service\Container;

class VirtualNIC extends \Google\Model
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


class_alias(VirtualNIC::class, 'Google_Service_Container_VirtualNIC');
