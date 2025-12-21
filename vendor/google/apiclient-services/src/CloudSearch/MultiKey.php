<?php


namespace Google\Service\CloudSearch;

class MultiKey extends \Google\Model
{
  
  public $clientAssignedPermId;
  
  public $serverId;

  
  public function setClientAssignedPermId($clientAssignedPermId)
  {
    $this->clientAssignedPermId = $clientAssignedPermId;
  }
  
  public function getClientAssignedPermId()
  {
    return $this->clientAssignedPermId;
  }
  
  public function setServerId($serverId)
  {
    $this->serverId = $serverId;
  }
  
  public function getServerId()
  {
    return $this->serverId;
  }
}


class_alias(MultiKey::class, 'Google_Service_CloudSearch_MultiKey');
