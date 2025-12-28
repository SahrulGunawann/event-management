<?php


namespace Google\Service\Baremetalsolution;

class RenameVolumeRequest extends \Google\Model
{
  
  public $newVolumeId;

  
  public function setNewVolumeId($newVolumeId)
  {
    $this->newVolumeId = $newVolumeId;
  }
  
  public function getNewVolumeId()
  {
    return $this->newVolumeId;
  }
}


class_alias(RenameVolumeRequest::class, 'Google_Service_Baremetalsolution_RenameVolumeRequest');
