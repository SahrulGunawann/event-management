<?php


namespace Google\Service\CloudSearch;

class OtrModificationEvent extends \Google\Model
{
  
  public $newOtrStatus;
  
  public $newOtrToggle;
  
  public $oldOtrStatus;
  
  public $oldOtrToggle;

  
  public function setNewOtrStatus($newOtrStatus)
  {
    $this->newOtrStatus = $newOtrStatus;
  }
  
  public function getNewOtrStatus()
  {
    return $this->newOtrStatus;
  }
  
  public function setNewOtrToggle($newOtrToggle)
  {
    $this->newOtrToggle = $newOtrToggle;
  }
  
  public function getNewOtrToggle()
  {
    return $this->newOtrToggle;
  }
  
  public function setOldOtrStatus($oldOtrStatus)
  {
    $this->oldOtrStatus = $oldOtrStatus;
  }
  
  public function getOldOtrStatus()
  {
    return $this->oldOtrStatus;
  }
  
  public function setOldOtrToggle($oldOtrToggle)
  {
    $this->oldOtrToggle = $oldOtrToggle;
  }
  
  public function getOldOtrToggle()
  {
    return $this->oldOtrToggle;
  }
}


class_alias(OtrModificationEvent::class, 'Google_Service_CloudSearch_OtrModificationEvent');
