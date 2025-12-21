<?php


namespace Google\Service\OracleDatabase;

class IdentityConnector extends \Google\Model
{
  
  public const CONNECTION_STATE_CONNECTION_STATE_UNSPECIFIED = 'CONNECTION_STATE_UNSPECIFIED';
  
  public const CONNECTION_STATE_CONNECTED = 'CONNECTED';
  
  public const CONNECTION_STATE_PARTIALLY_CONNECTED = 'PARTIALLY_CONNECTED';
  
  public const CONNECTION_STATE_DISCONNECTED = 'DISCONNECTED';
  
  public const CONNECTION_STATE_UNKNOWN = 'UNKNOWN';
  
  public $connectionState;
  
  public $serviceAgentEmail;

  
  public function setConnectionState($connectionState)
  {
    $this->connectionState = $connectionState;
  }
  
  public function getConnectionState()
  {
    return $this->connectionState;
  }
  
  public function setServiceAgentEmail($serviceAgentEmail)
  {
    $this->serviceAgentEmail = $serviceAgentEmail;
  }
  
  public function getServiceAgentEmail()
  {
    return $this->serviceAgentEmail;
  }
}


class_alias(IdentityConnector::class, 'Google_Service_OracleDatabase_IdentityConnector');
