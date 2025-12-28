<?php


namespace Google\Service\Directory;

class ChromeOsDeviceAction extends \Google\Model
{
  
  public $action;
  
  public $deprovisionReason;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setDeprovisionReason($deprovisionReason)
  {
    $this->deprovisionReason = $deprovisionReason;
  }
  
  public function getDeprovisionReason()
  {
    return $this->deprovisionReason;
  }
}


class_alias(ChromeOsDeviceAction::class, 'Google_Service_Directory_ChromeOsDeviceAction');
