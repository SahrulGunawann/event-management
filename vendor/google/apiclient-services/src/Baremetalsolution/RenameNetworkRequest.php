<?php


namespace Google\Service\Baremetalsolution;

class RenameNetworkRequest extends \Google\Model
{
  
  public $newNetworkId;

  
  public function setNewNetworkId($newNetworkId)
  {
    $this->newNetworkId = $newNetworkId;
  }
  
  public function getNewNetworkId()
  {
    return $this->newNetworkId;
  }
}


class_alias(RenameNetworkRequest::class, 'Google_Service_Baremetalsolution_RenameNetworkRequest');
