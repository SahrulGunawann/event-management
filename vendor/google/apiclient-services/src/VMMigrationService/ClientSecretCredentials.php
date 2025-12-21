<?php


namespace Google\Service\VMMigrationService;

class ClientSecretCredentials extends \Google\Model
{
  
  public $clientId;
  
  public $clientSecret;
  
  public $tenantId;

  
  public function setClientId($clientId)
  {
    $this->clientId = $clientId;
  }
  
  public function getClientId()
  {
    return $this->clientId;
  }
  
  public function setClientSecret($clientSecret)
  {
    $this->clientSecret = $clientSecret;
  }
  
  public function getClientSecret()
  {
    return $this->clientSecret;
  }
  
  public function setTenantId($tenantId)
  {
    $this->tenantId = $tenantId;
  }
  
  public function getTenantId()
  {
    return $this->tenantId;
  }
}


class_alias(ClientSecretCredentials::class, 'Google_Service_VMMigrationService_ClientSecretCredentials');
