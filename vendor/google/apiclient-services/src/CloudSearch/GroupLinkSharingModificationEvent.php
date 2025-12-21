<?php


namespace Google\Service\CloudSearch;

class GroupLinkSharingModificationEvent extends \Google\Model
{
  
  public $newStatus;

  
  public function setNewStatus($newStatus)
  {
    $this->newStatus = $newStatus;
  }
  
  public function getNewStatus()
  {
    return $this->newStatus;
  }
}


class_alias(GroupLinkSharingModificationEvent::class, 'Google_Service_CloudSearch_GroupLinkSharingModificationEvent');
