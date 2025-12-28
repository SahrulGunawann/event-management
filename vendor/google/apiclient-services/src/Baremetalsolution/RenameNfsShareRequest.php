<?php


namespace Google\Service\Baremetalsolution;

class RenameNfsShareRequest extends \Google\Model
{
  
  public $newNfsshareId;

  
  public function setNewNfsshareId($newNfsshareId)
  {
    $this->newNfsshareId = $newNfsshareId;
  }
  
  public function getNewNfsshareId()
  {
    return $this->newNfsshareId;
  }
}


class_alias(RenameNfsShareRequest::class, 'Google_Service_Baremetalsolution_RenameNfsShareRequest');
