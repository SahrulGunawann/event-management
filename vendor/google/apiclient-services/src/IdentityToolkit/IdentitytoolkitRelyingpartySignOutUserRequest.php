<?php


namespace Google\Service\IdentityToolkit;

class IdentitytoolkitRelyingpartySignOutUserRequest extends \Google\Model
{
  
  public $instanceId;
  
  public $localId;

  
  public function setInstanceId($instanceId)
  {
    $this->instanceId = $instanceId;
  }
  
  public function getInstanceId()
  {
    return $this->instanceId;
  }
  
  public function setLocalId($localId)
  {
    $this->localId = $localId;
  }
  
  public function getLocalId()
  {
    return $this->localId;
  }
}


class_alias(IdentitytoolkitRelyingpartySignOutUserRequest::class, 'Google_Service_IdentityToolkit_IdentitytoolkitRelyingpartySignOutUserRequest');
