<?php


namespace Google\Service\MigrationCenterAPI;

class Selinux extends \Google\Model
{
  
  public $enabled;
  
  public $mode;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
}


class_alias(Selinux::class, 'Google_Service_MigrationCenterAPI_Selinux');
