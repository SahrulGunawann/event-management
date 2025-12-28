<?php


namespace Google\Service\BigQueryConnectionService;

class AzureProperties extends \Google\Model
{
  
  public $application;
  
  public $clientId;
  
  public $customerTenantId;
  
  public $federatedApplicationClientId;
  
  public $identity;
  
  public $objectId;
  
  public $redirectUri;

  
  public function setApplication($application)
  {
    $this->application = $application;
  }
  
  public function getApplication()
  {
    return $this->application;
  }
  
  public function setClientId($clientId)
  {
    $this->clientId = $clientId;
  }
  
  public function getClientId()
  {
    return $this->clientId;
  }
  
  public function setCustomerTenantId($customerTenantId)
  {
    $this->customerTenantId = $customerTenantId;
  }
  
  public function getCustomerTenantId()
  {
    return $this->customerTenantId;
  }
  
  public function setFederatedApplicationClientId($federatedApplicationClientId)
  {
    $this->federatedApplicationClientId = $federatedApplicationClientId;
  }
  
  public function getFederatedApplicationClientId()
  {
    return $this->federatedApplicationClientId;
  }
  
  public function setIdentity($identity)
  {
    $this->identity = $identity;
  }
  
  public function getIdentity()
  {
    return $this->identity;
  }
  
  public function setObjectId($objectId)
  {
    $this->objectId = $objectId;
  }
  
  public function getObjectId()
  {
    return $this->objectId;
  }
  
  public function setRedirectUri($redirectUri)
  {
    $this->redirectUri = $redirectUri;
  }
  
  public function getRedirectUri()
  {
    return $this->redirectUri;
  }
}


class_alias(AzureProperties::class, 'Google_Service_BigQueryConnectionService_AzureProperties');
