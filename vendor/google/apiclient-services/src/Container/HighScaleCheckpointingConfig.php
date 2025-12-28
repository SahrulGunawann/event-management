<?php


namespace Google\Service\Container;

class HighScaleCheckpointingConfig extends \Google\Model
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


class_alias(HighScaleCheckpointingConfig::class, 'Google_Service_Container_HighScaleCheckpointingConfig');
