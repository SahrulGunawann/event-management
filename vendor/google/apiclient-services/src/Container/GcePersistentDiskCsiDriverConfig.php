<?php


namespace Google\Service\Container;

class GcePersistentDiskCsiDriverConfig extends \Google\Model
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


class_alias(GcePersistentDiskCsiDriverConfig::class, 'Google_Service_Container_GcePersistentDiskCsiDriverConfig');
