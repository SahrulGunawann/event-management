<?php


namespace Google\Service\VMMigrationService;

class AzureSourceDetails extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public $azureLocation;
  protected $clientSecretCredsType = ClientSecretCredentials::class;
  protected $clientSecretCredsDataType = '';
  protected $errorType = Status::class;
  protected $errorDataType = '';
  
  public $migrationResourcesUserTags;
  
  public $resourceGroupId;
  
  public $state;
  
  public $subscriptionId;

  
  public function setAzureLocation($azureLocation)
  {
    $this->azureLocation = $azureLocation;
  }
  
  public function getAzureLocation()
  {
    return $this->azureLocation;
  }
  
  public function setClientSecretCreds(ClientSecretCredentials $clientSecretCreds)
  {
    $this->clientSecretCreds = $clientSecretCreds;
  }
  
  public function getClientSecretCreds()
  {
    return $this->clientSecretCreds;
  }
  
  public function setError(Status $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setMigrationResourcesUserTags($migrationResourcesUserTags)
  {
    $this->migrationResourcesUserTags = $migrationResourcesUserTags;
  }
  
  public function getMigrationResourcesUserTags()
  {
    return $this->migrationResourcesUserTags;
  }
  
  public function setResourceGroupId($resourceGroupId)
  {
    $this->resourceGroupId = $resourceGroupId;
  }
  
  public function getResourceGroupId()
  {
    return $this->resourceGroupId;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setSubscriptionId($subscriptionId)
  {
    $this->subscriptionId = $subscriptionId;
  }
  
  public function getSubscriptionId()
  {
    return $this->subscriptionId;
  }
}


class_alias(AzureSourceDetails::class, 'Google_Service_VMMigrationService_AzureSourceDetails');
