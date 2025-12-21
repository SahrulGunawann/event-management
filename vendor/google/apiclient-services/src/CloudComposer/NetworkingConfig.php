<?php


namespace Google\Service\CloudComposer;

class NetworkingConfig extends \Google\Model
{
  
  public const CONNECTION_TYPE_CONNECTION_TYPE_UNSPECIFIED = 'CONNECTION_TYPE_UNSPECIFIED';
  
  public const CONNECTION_TYPE_VPC_PEERING = 'VPC_PEERING';
  
  public const CONNECTION_TYPE_PRIVATE_SERVICE_CONNECT = 'PRIVATE_SERVICE_CONNECT';
  
  public $connectionType;

  
  public function setConnectionType($connectionType)
  {
    $this->connectionType = $connectionType;
  }
  
  public function getConnectionType()
  {
    return $this->connectionType;
  }
}


class_alias(NetworkingConfig::class, 'Google_Service_CloudComposer_NetworkingConfig');
