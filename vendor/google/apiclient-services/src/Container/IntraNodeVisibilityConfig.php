<?php


namespace Google\Service\Container;

class IntraNodeVisibilityConfig extends \Google\Model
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


class_alias(IntraNodeVisibilityConfig::class, 'Google_Service_Container_IntraNodeVisibilityConfig');
