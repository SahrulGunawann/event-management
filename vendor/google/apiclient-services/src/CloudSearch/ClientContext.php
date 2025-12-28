<?php


namespace Google\Service\CloudSearch;

class ClientContext extends \Google\Model
{
  
  public $clientOperationId;
  
  public $clientType;
  protected $sessionContextType = SessionContext::class;
  protected $sessionContextDataType = '';
  
  public $userIp;

  
  public function setClientOperationId($clientOperationId)
  {
    $this->clientOperationId = $clientOperationId;
  }
  
  public function getClientOperationId()
  {
    return $this->clientOperationId;
  }
  
  public function setClientType($clientType)
  {
    $this->clientType = $clientType;
  }
  
  public function getClientType()
  {
    return $this->clientType;
  }
  
  public function setSessionContext(SessionContext $sessionContext)
  {
    $this->sessionContext = $sessionContext;
  }
  
  public function getSessionContext()
  {
    return $this->sessionContext;
  }
  
  public function setUserIp($userIp)
  {
    $this->userIp = $userIp;
  }
  
  public function getUserIp()
  {
    return $this->userIp;
  }
}


class_alias(ClientContext::class, 'Google_Service_CloudSearch_ClientContext');
