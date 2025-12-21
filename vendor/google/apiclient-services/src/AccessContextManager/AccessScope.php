<?php


namespace Google\Service\AccessContextManager;

class AccessScope extends \Google\Model
{
  protected $clientScopeType = ClientScope::class;
  protected $clientScopeDataType = '';

  
  public function setClientScope(ClientScope $clientScope)
  {
    $this->clientScope = $clientScope;
  }
  
  public function getClientScope()
  {
    return $this->clientScope;
  }
}


class_alias(AccessScope::class, 'Google_Service_AccessContextManager_AccessScope');
