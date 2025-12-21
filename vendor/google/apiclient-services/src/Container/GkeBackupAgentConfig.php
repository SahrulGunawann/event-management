<?php


namespace Google\Service\Container;

class GkeBackupAgentConfig extends \Google\Model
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


class_alias(GkeBackupAgentConfig::class, 'Google_Service_Container_GkeBackupAgentConfig');
