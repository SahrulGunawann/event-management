<?php


namespace Google\Service\Pubsub;

class AzureEventHubs extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_EVENT_HUBS_PERMISSION_DENIED = 'EVENT_HUBS_PERMISSION_DENIED';
  
  public const STATE_PUBLISH_PERMISSION_DENIED = 'PUBLISH_PERMISSION_DENIED';
  
  public const STATE_NAMESPACE_NOT_FOUND = 'NAMESPACE_NOT_FOUND';
  
  public const STATE_EVENT_HUB_NOT_FOUND = 'EVENT_HUB_NOT_FOUND';
  
  public const STATE_SUBSCRIPTION_NOT_FOUND = 'SUBSCRIPTION_NOT_FOUND';
  
  public const STATE_RESOURCE_GROUP_NOT_FOUND = 'RESOURCE_GROUP_NOT_FOUND';
  
  public $clientId;
  
  public $eventHub;
  
  public $gcpServiceAccount;
  
  public $namespace;
  
  public $resourceGroup;
  
  public $state;
  
  public $subscriptionId;
  
  public $tenantId;

  
  public function setClientId($clientId)
  {
    $this->clientId = $clientId;
  }
  
  public function getClientId()
  {
    return $this->clientId;
  }
  
  public function setEventHub($eventHub)
  {
    $this->eventHub = $eventHub;
  }
  
  public function getEventHub()
  {
    return $this->eventHub;
  }
  
  public function setGcpServiceAccount($gcpServiceAccount)
  {
    $this->gcpServiceAccount = $gcpServiceAccount;
  }
  
  public function getGcpServiceAccount()
  {
    return $this->gcpServiceAccount;
  }
  
  public function setNamespace($namespace)
  {
    $this->namespace = $namespace;
  }
  
  public function getNamespace()
  {
    return $this->namespace;
  }
  
  public function setResourceGroup($resourceGroup)
  {
    $this->resourceGroup = $resourceGroup;
  }
  
  public function getResourceGroup()
  {
    return $this->resourceGroup;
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
  
  public function setTenantId($tenantId)
  {
    $this->tenantId = $tenantId;
  }
  
  public function getTenantId()
  {
    return $this->tenantId;
  }
}


class_alias(AzureEventHubs::class, 'Google_Service_Pubsub_AzureEventHubs');
