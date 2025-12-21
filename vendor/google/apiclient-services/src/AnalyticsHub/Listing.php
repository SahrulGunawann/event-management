<?php


namespace Google\Service\AnalyticsHub;

class Listing extends \Google\Collection
{
  
  public const DISCOVERY_TYPE_DISCOVERY_TYPE_UNSPECIFIED = 'DISCOVERY_TYPE_UNSPECIFIED';
  
  public const DISCOVERY_TYPE_DISCOVERY_TYPE_PRIVATE = 'DISCOVERY_TYPE_PRIVATE';
  
  public const DISCOVERY_TYPE_DISCOVERY_TYPE_PUBLIC = 'DISCOVERY_TYPE_PUBLIC';
  
  public const RESOURCE_TYPE_SHARED_RESOURCE_TYPE_UNSPECIFIED = 'SHARED_RESOURCE_TYPE_UNSPECIFIED';
  
  public const RESOURCE_TYPE_BIGQUERY_DATASET = 'BIGQUERY_DATASET';
  
  public const RESOURCE_TYPE_PUBSUB_TOPIC = 'PUBSUB_TOPIC';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  protected $collection_key = 'categories';
  
  public $allowOnlyMetadataSharing;
  protected $bigqueryDatasetType = BigQueryDatasetSource::class;
  protected $bigqueryDatasetDataType = '';
  
  public $categories;
  protected $commercialInfoType = GoogleCloudBigqueryAnalyticshubV1ListingCommercialInfo::class;
  protected $commercialInfoDataType = '';
  protected $dataProviderType = DataProvider::class;
  protected $dataProviderDataType = '';
  
  public $description;
  
  public $discoveryType;
  
  public $displayName;
  
  public $documentation;
  
  public $icon;
  
  public $logLinkedDatasetQueryUserEmail;
  
  public $name;
  
  public $primaryContact;
  protected $publisherType = Publisher::class;
  protected $publisherDataType = '';
  protected $pubsubTopicType = PubSubTopicSource::class;
  protected $pubsubTopicDataType = '';
  
  public $requestAccess;
  
  public $resourceType;
  protected $restrictedExportConfigType = RestrictedExportConfig::class;
  protected $restrictedExportConfigDataType = '';
  
  public $state;
  protected $storedProcedureConfigType = StoredProcedureConfig::class;
  protected $storedProcedureConfigDataType = '';

  
  public function setAllowOnlyMetadataSharing($allowOnlyMetadataSharing)
  {
    $this->allowOnlyMetadataSharing = $allowOnlyMetadataSharing;
  }
  
  public function getAllowOnlyMetadataSharing()
  {
    return $this->allowOnlyMetadataSharing;
  }
  
  public function setBigqueryDataset(BigQueryDatasetSource $bigqueryDataset)
  {
    $this->bigqueryDataset = $bigqueryDataset;
  }
  
  public function getBigqueryDataset()
  {
    return $this->bigqueryDataset;
  }
  
  public function setCategories($categories)
  {
    $this->categories = $categories;
  }
  
  public function getCategories()
  {
    return $this->categories;
  }
  
  public function setCommercialInfo(GoogleCloudBigqueryAnalyticshubV1ListingCommercialInfo $commercialInfo)
  {
    $this->commercialInfo = $commercialInfo;
  }
  
  public function getCommercialInfo()
  {
    return $this->commercialInfo;
  }
  
  public function setDataProvider(DataProvider $dataProvider)
  {
    $this->dataProvider = $dataProvider;
  }
  
  public function getDataProvider()
  {
    return $this->dataProvider;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDiscoveryType($discoveryType)
  {
    $this->discoveryType = $discoveryType;
  }
  
  public function getDiscoveryType()
  {
    return $this->discoveryType;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setDocumentation($documentation)
  {
    $this->documentation = $documentation;
  }
  
  public function getDocumentation()
  {
    return $this->documentation;
  }
  
  public function setIcon($icon)
  {
    $this->icon = $icon;
  }
  
  public function getIcon()
  {
    return $this->icon;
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
  
  public function setPrimaryContact($primaryContact)
  {
    $this->primaryContact = $primaryContact;
  }
  
  public function getPrimaryContact()
  {
    return $this->primaryContact;
  }
  
  public function setPublisher(Publisher $publisher)
  {
    $this->publisher = $publisher;
  }
  
  public function getPublisher()
  {
    return $this->publisher;
  }
  
  public function setPubsubTopic(PubSubTopicSource $pubsubTopic)
  {
    $this->pubsubTopic = $pubsubTopic;
  }
  
  public function getPubsubTopic()
  {
    return $this->pubsubTopic;
  }
  
  public function setRequestAccess($requestAccess)
  {
    $this->requestAccess = $requestAccess;
  }
  
  public function getRequestAccess()
  {
    return $this->requestAccess;
  }
  
  public function setResourceType($resourceType)
  {
    $this->resourceType = $resourceType;
  }
  
  public function getResourceType()
  {
    return $this->resourceType;
  }
  
  public function setRestrictedExportConfig(RestrictedExportConfig $restrictedExportConfig)
  {
    $this->restrictedExportConfig = $restrictedExportConfig;
  }
  
  public function getRestrictedExportConfig()
  {
    return $this->restrictedExportConfig;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStoredProcedureConfig(StoredProcedureConfig $storedProcedureConfig)
  {
    $this->storedProcedureConfig = $storedProcedureConfig;
  }
  
  public function getStoredProcedureConfig()
  {
    return $this->storedProcedureConfig;
  }
}


class_alias(Listing::class, 'Google_Service_AnalyticsHub_Listing');
