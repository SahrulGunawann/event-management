<?php


namespace Google\Service\Container;

class ParallelstoreCsiDriverConfig extends \Google\Model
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


class_alias(ParallelstoreCsiDriverConfig::class, 'Google_Service_Container_ParallelstoreCsiDriverConfig');
