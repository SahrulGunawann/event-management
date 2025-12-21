<?php


namespace Google\Service\AndroidPublisher;

class CreateDraftAppRecoveryRequest extends \Google\Model
{
  protected $remoteInAppUpdateType = RemoteInAppUpdate::class;
  protected $remoteInAppUpdateDataType = '';
  protected $targetingType = Targeting::class;
  protected $targetingDataType = '';

  
  public function setRemoteInAppUpdate(RemoteInAppUpdate $remoteInAppUpdate)
  {
    $this->remoteInAppUpdate = $remoteInAppUpdate;
  }
  
  public function getRemoteInAppUpdate()
  {
    return $this->remoteInAppUpdate;
  }
  
  public function setTargeting(Targeting $targeting)
  {
    $this->targeting = $targeting;
  }
  
  public function getTargeting()
  {
    return $this->targeting;
  }
}


class_alias(CreateDraftAppRecoveryRequest::class, 'Google_Service_AndroidPublisher_CreateDraftAppRecoveryRequest');
