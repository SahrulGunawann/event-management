<?php


namespace Google\Service\Genomics;

class ContainerKilledEvent extends \Google\Model
{
  
  public $actionId;

  
  public function setActionId($actionId)
  {
    $this->actionId = $actionId;
  }
  
  public function getActionId()
  {
    return $this->actionId;
  }
}


class_alias(ContainerKilledEvent::class, 'Google_Service_Genomics_ContainerKilledEvent');
