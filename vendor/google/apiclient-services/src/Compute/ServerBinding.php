<?php


namespace Google\Service\Compute;

class ServerBinding extends \Google\Model
{
  
  public const TYPE_RESTART_NODE_ON_ANY_SERVER = 'RESTART_NODE_ON_ANY_SERVER';
  
  public const TYPE_RESTART_NODE_ON_MINIMAL_SERVERS = 'RESTART_NODE_ON_MINIMAL_SERVERS';
  public const TYPE_SERVER_BINDING_TYPE_UNSPECIFIED = 'SERVER_BINDING_TYPE_UNSPECIFIED';
  
  public $type;

  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(ServerBinding::class, 'Google_Service_Compute_ServerBinding');
