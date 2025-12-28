<?php


namespace Google\Service\CloudControlsPartnerService;

class EkmConnection extends \Google\Model
{
  
  public const CONNECTION_STATE_CONNECTION_STATE_UNSPECIFIED = 'CONNECTION_STATE_UNSPECIFIED';
  
  public const CONNECTION_STATE_AVAILABLE = 'AVAILABLE';
  
  public const CONNECTION_STATE_NOT_AVAILABLE = 'NOT_AVAILABLE';
  
  public const CONNECTION_STATE_ERROR = 'ERROR';
  
  public const CONNECTION_STATE_PERMISSION_DENIED = 'PERMISSION_DENIED';
  protected $connectionErrorType = ConnectionError::class;
  protected $connectionErrorDataType = '';
  
  public $connectionName;
  
  public $connectionState;

  
  public function setConnectionError(ConnectionError $connectionError)
  {
    $this->connectionError = $connectionError;
  }
  
  public function getConnectionError()
  {
    return $this->connectionError;
  }
  
  public function setConnectionName($connectionName)
  {
    $this->connectionName = $connectionName;
  }
  
  public function getConnectionName()
  {
    return $this->connectionName;
  }
  
  public function setConnectionState($connectionState)
  {
    $this->connectionState = $connectionState;
  }
  
  public function getConnectionState()
  {
    return $this->connectionState;
  }
}


class_alias(EkmConnection::class, 'Google_Service_CloudControlsPartnerService_EkmConnection');
