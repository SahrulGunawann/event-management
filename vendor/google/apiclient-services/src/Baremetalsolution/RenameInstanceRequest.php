<?php


namespace Google\Service\Baremetalsolution;

class RenameInstanceRequest extends \Google\Model
{
  
  public $newInstanceId;

  
  public function setNewInstanceId($newInstanceId)
  {
    $this->newInstanceId = $newInstanceId;
  }
  
  public function getNewInstanceId()
  {
    return $this->newInstanceId;
  }
}


class_alias(RenameInstanceRequest::class, 'Google_Service_Baremetalsolution_RenameInstanceRequest');
