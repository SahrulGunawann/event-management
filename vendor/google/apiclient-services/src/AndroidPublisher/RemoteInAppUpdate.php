<?php


namespace Google\Service\AndroidPublisher;

class RemoteInAppUpdate extends \Google\Model
{
  
  public $isRemoteInAppUpdateRequested;

  
  public function setIsRemoteInAppUpdateRequested($isRemoteInAppUpdateRequested)
  {
    $this->isRemoteInAppUpdateRequested = $isRemoteInAppUpdateRequested;
  }
  
  public function getIsRemoteInAppUpdateRequested()
  {
    return $this->isRemoteInAppUpdateRequested;
  }
}


class_alias(RemoteInAppUpdate::class, 'Google_Service_AndroidPublisher_RemoteInAppUpdate');
