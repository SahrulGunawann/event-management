<?php


namespace Google\Service\Directory;

class MobileDeviceAction extends \Google\Model
{
  
  public $action;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
}


class_alias(MobileDeviceAction::class, 'Google_Service_Directory_MobileDeviceAction');
