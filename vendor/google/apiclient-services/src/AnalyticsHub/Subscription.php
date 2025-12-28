<?php


namespace Google\Service\AnalyticsHub;

class Subscription extends \Google\Collection
{
  
  public const RESOURCE_TYPE_SHARED_RESOURCE_TYPE_UNSPECIFIED = 'SHARED_RESOURCE_TYPE_UNSPECIFIED';
  
  public const RESOURCE_TYPE_BIGQUERY_DATASET = 'BIGQUERY_DATASET';
  
  public const RESOURCE_TYPE_PUBSUB_TOPIC = 'PUBSUB_TOPIC';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_STATE_ACTIVE = 'STATE_ACTIVE';
  
  public const STATE_STATE_STALE = 'STATE_STALE';
  
  public const STATE_STATE_INACTIVE = 'STATE_INACTIVE';
  protected $collection_key = 'linkedResources';
  protected $commercialInfoType = GoogleCloudBigqueryAnalyticshubV1SubscriptionCommercialInfo::class;
  protected $commercialInfoDataType = '';
  
  public $creationTime;
  
  public $dataExchange;
  protected $destinationDatasetType = DestinationDataset::class;
  protected $destinationDatasetDataType = '';
  
  public $lastModifyTime;
  protected $linkedDatasetMapType = LinkedResource::class;
  protected $linkedDatasetMapDataType = 'map';
  protected $linkedResourcesType = LinkedResource::class;
  protected $linkedResourcesDataType = 'array';
  
  public $listing;
  
  public $logLinkedDatasetQueryUserEmail;
  
  public $name;
  
  public $organizationDisplayName;
  
  public $organizationId;
  
  public $resourceType;
  
  public $state;
  
  public $subscriberContact;

  
  public function setCommercialInfo(GoogleCloudBigqueryAnalyticshubV1SubscriptionCommercialInfo $commercialInfo)
  {
    $this->commercialInfo = $commercialInfo;
  }
  
  public function getCommercialInfo()
  {
    return $this->commercialInfo;
  }
  
  public function setCreationTime($creationTime)
  {
    $this->creationTime = $creationTime;
  }
  
  public function getCreationTime()
  {
    return $this->creationTime;
  }
  
  public function setDataExchange($dataExchange)
  {
    $this->dataExchange = $dataExchange;
  }
  
  public function getDataExchange()
  {
    return $this->dataExchange;
  }
  
  public function setDestinationDataset(DestinationDataset $destinationDataset)
  {
    $this->destinationDataset = $destinationDataset;
  }
  
  public function getDestinationDataset()
  {
    return $this->destinationDataset;
  }
  
  public function setLastModifyTime($lastModifyTime)
  {
    $this->lastModifyTime = $lastModifyTime;
  }
  
  public function getLastModifyTime()
  {
    return $this->lastModifyTime;
  }
  
  public function setLinkedDatasetMap($linkedDatasetMap)
  {
    $this->linkedDatasetMap = $linkedDatasetMap;
  }
  
  public function getLinkedDatasetMap()
  {
    return $this->linkedDatasetMap;
  }
  
  public function setLinkedResources($linkedResources)
  {
    $this->linkedResources = $linkedResources;
  }
  
  public function getLinkedResources()
  {
    return $this->linkedResources;
  }
  
  public function setListing($listing)
  {
    $this->listing = $listing;
  }
  
  public function getListing()
  {
    return $this->listing;
  }
  
  public function setLogLinkedDatasetQueryUserEmail($logLinkedDatasetQueryUserEmail)
  {
    $this->logLinkedDatasetQueryUserEmail = $logLinkedDatasetQueryUserEmail;
  }
  
  public function getLogLinkedDatasetQueryUserEmail()
  {
    return $this->logLinkedDatasetQueryUserEmail;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOrganizationDisplayName($organizationDisplayName)
  {
    $this->organizationDisplayName = $organizationDisplayName;
  }
  
  public function getOrganizationDisplayName()
  {
    return $this->organizationDisplayName;
  }
  
  public function setOrganizationId($organizationId)
  {
    $this->organizationId = $organizationId;
  }
  
  public function getOrganizationId()
  {
    return $this->organizationId;
  }
  
  public function setResourceType($resourceType)
  {
    $this->resourceType = $resourceType;
  }
  
  public function getResourceType()
  {
    return $this->resourceType;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setSubscriberContact($subscriberContact)
  {
    $this->subscriberContact = $subscriberContact;
  }
  
  public function getSubscriberContact()
  {
    return $this->subscriberContact;
  }
}


class_alias(Subscription::class, 'Google_Service_AnalyticsHub_Subscription');
