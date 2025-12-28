<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1Organization extends \Google\Collection
{
  
  public const BILLING_TYPE_BILLING_TYPE_UNSPECIFIED = 'BILLING_TYPE_UNSPECIFIED';
  
  public const BILLING_TYPE_SUBSCRIPTION = 'SUBSCRIPTION';
  
  public const BILLING_TYPE_EVALUATION = 'EVALUATION';
  
  public const BILLING_TYPE_PAYG = 'PAYG';
  
  public const RUNTIME_TYPE_RUNTIME_TYPE_UNSPECIFIED = 'RUNTIME_TYPE_UNSPECIFIED';
  
  public const RUNTIME_TYPE_CLOUD = 'CLOUD';
  
  public const RUNTIME_TYPE_HYBRID = 'HYBRID';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const SUBSCRIPTION_PLAN_SUBSCRIPTION_PLAN_UNSPECIFIED = 'SUBSCRIPTION_PLAN_UNSPECIFIED';
  
  public const SUBSCRIPTION_PLAN_SUBSCRIPTION_2021 = 'SUBSCRIPTION_2021';
  
  public const SUBSCRIPTION_PLAN_SUBSCRIPTION_2024 = 'SUBSCRIPTION_2024';
  
  public const SUBSCRIPTION_TYPE_SUBSCRIPTION_TYPE_UNSPECIFIED = 'SUBSCRIPTION_TYPE_UNSPECIFIED';
  
  public const SUBSCRIPTION_TYPE_PAID = 'PAID';
  
  public const SUBSCRIPTION_TYPE_TRIAL = 'TRIAL';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_TYPE_TRIAL = 'TYPE_TRIAL';
  
  public const TYPE_TYPE_PAID = 'TYPE_PAID';
  
  public const TYPE_TYPE_INTERNAL = 'TYPE_INTERNAL';
  protected $collection_key = 'environments';
  protected $addonsConfigType = GoogleCloudApigeeV1AddonsConfig::class;
  protected $addonsConfigDataType = '';
  
  public $analyticsRegion;
  
  public $apiConsumerDataEncryptionKeyName;
  
  public $apiConsumerDataLocation;
  
  public $apigeeProjectId;
  
  public $attributes;
  
  public $authorizedNetwork;
  
  public $billingType;
  
  public $caCertificate;
  
  public $controlPlaneEncryptionKeyName;
  
  public $createdAt;
  
  public $customerName;
  
  public $description;
  
  public $disableVpcPeering;
  
  public $displayName;
  
  public $environments;
  
  public $expiresAt;
  
  public $lastModifiedAt;
  
  public $name;
  
  public $networkEgressRestricted;
  
  public $portalDisabled;
  
  public $projectId;
  protected $propertiesType = GoogleCloudApigeeV1Properties::class;
  protected $propertiesDataType = '';
  
  public $runtimeDatabaseEncryptionKeyName;
  
  public $runtimeType;
  
  public $state;
  
  public $subscriptionPlan;
  
  public $subscriptionType;
  
  public $type;

  
  public function setAddonsConfig(GoogleCloudApigeeV1AddonsConfig $addonsConfig)
  {
    $this->addonsConfig = $addonsConfig;
  }
  
  public function getAddonsConfig()
  {
    return $this->addonsConfig;
  }
  
  public function setAnalyticsRegion($analyticsRegion)
  {
    $this->analyticsRegion = $analyticsRegion;
  }
  
  public function getAnalyticsRegion()
  {
    return $this->analyticsRegion;
  }
  
  public function setApiConsumerDataEncryptionKeyName($apiConsumerDataEncryptionKeyName)
  {
    $this->apiConsumerDataEncryptionKeyName = $apiConsumerDataEncryptionKeyName;
  }
  
  public function getApiConsumerDataEncryptionKeyName()
  {
    return $this->apiConsumerDataEncryptionKeyName;
  }
  
  public function setApiConsumerDataLocation($apiConsumerDataLocation)
  {
    $this->apiConsumerDataLocation = $apiConsumerDataLocation;
  }
  
  public function getApiConsumerDataLocation()
  {
    return $this->apiConsumerDataLocation;
  }
  
  public function setApigeeProjectId($apigeeProjectId)
  {
    $this->apigeeProjectId = $apigeeProjectId;
  }
  
  public function getApigeeProjectId()
  {
    return $this->apigeeProjectId;
  }
  
  public function setAttributes($attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setAuthorizedNetwork($authorizedNetwork)
  {
    $this->authorizedNetwork = $authorizedNetwork;
  }
  
  public function getAuthorizedNetwork()
  {
    return $this->authorizedNetwork;
  }
  
  public function setBillingType($billingType)
  {
    $this->billingType = $billingType;
  }
  
  public function getBillingType()
  {
    return $this->billingType;
  }
  
  public function setCaCertificate($caCertificate)
  {
    $this->caCertificate = $caCertificate;
  }
  
  public function getCaCertificate()
  {
    return $this->caCertificate;
  }
  
  public function setControlPlaneEncryptionKeyName($controlPlaneEncryptionKeyName)
  {
    $this->controlPlaneEncryptionKeyName = $controlPlaneEncryptionKeyName;
  }
  
  public function getControlPlaneEncryptionKeyName()
  {
    return $this->controlPlaneEncryptionKeyName;
  }
  
  public function setCreatedAt($createdAt)
  {
    $this->createdAt = $createdAt;
  }
  
  public function getCreatedAt()
  {
    return $this->createdAt;
  }
  
  public function setCustomerName($customerName)
  {
    $this->customerName = $customerName;
  }
  
  public function getCustomerName()
  {
    return $this->customerName;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisableVpcPeering($disableVpcPeering)
  {
    $this->disableVpcPeering = $disableVpcPeering;
  }
  
  public function getDisableVpcPeering()
  {
    return $this->disableVpcPeering;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEnvironments($environments)
  {
    $this->environments = $environments;
  }
  
  public function getEnvironments()
  {
    return $this->environments;
  }
  
  public function setExpiresAt($expiresAt)
  {
    $this->expiresAt = $expiresAt;
  }
  
  public function getExpiresAt()
  {
    return $this->expiresAt;
  }
  
  public function setLastModifiedAt($lastModifiedAt)
  {
    $this->lastModifiedAt = $lastModifiedAt;
  }
  
  public function getLastModifiedAt()
  {
    return $this->lastModifiedAt;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetworkEgressRestricted($networkEgressRestricted)
  {
    $this->networkEgressRestricted = $networkEgressRestricted;
  }
  
  public function getNetworkEgressRestricted()
  {
    return $this->networkEgressRestricted;
  }
  
  public function setPortalDisabled($portalDisabled)
  {
    $this->portalDisabled = $portalDisabled;
  }
  
  public function getPortalDisabled()
  {
    return $this->portalDisabled;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setProperties(GoogleCloudApigeeV1Properties $properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
  
  public function setRuntimeDatabaseEncryptionKeyName($runtimeDatabaseEncryptionKeyName)
  {
    $this->runtimeDatabaseEncryptionKeyName = $runtimeDatabaseEncryptionKeyName;
  }
  
  public function getRuntimeDatabaseEncryptionKeyName()
  {
    return $this->runtimeDatabaseEncryptionKeyName;
  }
  
  public function setRuntimeType($runtimeType)
  {
    $this->runtimeType = $runtimeType;
  }
  
  public function getRuntimeType()
  {
    return $this->runtimeType;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setSubscriptionPlan($subscriptionPlan)
  {
    $this->subscriptionPlan = $subscriptionPlan;
  }
  
  public function getSubscriptionPlan()
  {
    return $this->subscriptionPlan;
  }
  
  public function setSubscriptionType($subscriptionType)
  {
    $this->subscriptionType = $subscriptionType;
  }
  
  public function getSubscriptionType()
  {
    return $this->subscriptionType;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudApigeeV1Organization::class, 'Google_Service_Apigee_GoogleCloudApigeeV1Organization');
