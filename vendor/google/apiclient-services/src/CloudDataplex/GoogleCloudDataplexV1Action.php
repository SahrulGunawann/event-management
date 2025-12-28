<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1Action extends \Google\Collection
{
  
  public const CATEGORY_CATEGORY_UNSPECIFIED = 'CATEGORY_UNSPECIFIED';
  
  public const CATEGORY_RESOURCE_MANAGEMENT = 'RESOURCE_MANAGEMENT';
  
  public const CATEGORY_SECURITY_POLICY = 'SECURITY_POLICY';
  
  public const CATEGORY_DATA_DISCOVERY = 'DATA_DISCOVERY';
  protected $collection_key = 'dataLocations';
  
  public $asset;
  
  public $category;
  
  public $dataLocations;
  
  public $detectTime;
  protected $failedSecurityPolicyApplyType = GoogleCloudDataplexV1ActionFailedSecurityPolicyApply::class;
  protected $failedSecurityPolicyApplyDataType = '';
  protected $incompatibleDataSchemaType = GoogleCloudDataplexV1ActionIncompatibleDataSchema::class;
  protected $incompatibleDataSchemaDataType = '';
  protected $invalidDataFormatType = GoogleCloudDataplexV1ActionInvalidDataFormat::class;
  protected $invalidDataFormatDataType = '';
  protected $invalidDataOrganizationType = GoogleCloudDataplexV1ActionInvalidDataOrganization::class;
  protected $invalidDataOrganizationDataType = '';
  protected $invalidDataPartitionType = GoogleCloudDataplexV1ActionInvalidDataPartition::class;
  protected $invalidDataPartitionDataType = '';
  
  public $issue;
  
  public $lake;
  protected $missingDataType = GoogleCloudDataplexV1ActionMissingData::class;
  protected $missingDataDataType = '';
  protected $missingResourceType = GoogleCloudDataplexV1ActionMissingResource::class;
  protected $missingResourceDataType = '';
  
  public $name;
  protected $unauthorizedResourceType = GoogleCloudDataplexV1ActionUnauthorizedResource::class;
  protected $unauthorizedResourceDataType = '';
  
  public $zone;

  
  public function setAsset($asset)
  {
    $this->asset = $asset;
  }
  
  public function getAsset()
  {
    return $this->asset;
  }
  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setDataLocations($dataLocations)
  {
    $this->dataLocations = $dataLocations;
  }
  
  public function getDataLocations()
  {
    return $this->dataLocations;
  }
  
  public function setDetectTime($detectTime)
  {
    $this->detectTime = $detectTime;
  }
  
  public function getDetectTime()
  {
    return $this->detectTime;
  }
  
  public function setFailedSecurityPolicyApply(GoogleCloudDataplexV1ActionFailedSecurityPolicyApply $failedSecurityPolicyApply)
  {
    $this->failedSecurityPolicyApply = $failedSecurityPolicyApply;
  }
  
  public function getFailedSecurityPolicyApply()
  {
    return $this->failedSecurityPolicyApply;
  }
  
  public function setIncompatibleDataSchema(GoogleCloudDataplexV1ActionIncompatibleDataSchema $incompatibleDataSchema)
  {
    $this->incompatibleDataSchema = $incompatibleDataSchema;
  }
  
  public function getIncompatibleDataSchema()
  {
    return $this->incompatibleDataSchema;
  }
  
  public function setInvalidDataFormat(GoogleCloudDataplexV1ActionInvalidDataFormat $invalidDataFormat)
  {
    $this->invalidDataFormat = $invalidDataFormat;
  }
  
  public function getInvalidDataFormat()
  {
    return $this->invalidDataFormat;
  }
  
  public function setInvalidDataOrganization(GoogleCloudDataplexV1ActionInvalidDataOrganization $invalidDataOrganization)
  {
    $this->invalidDataOrganization = $invalidDataOrganization;
  }
  
  public function getInvalidDataOrganization()
  {
    return $this->invalidDataOrganization;
  }
  
  public function setInvalidDataPartition(GoogleCloudDataplexV1ActionInvalidDataPartition $invalidDataPartition)
  {
    $this->invalidDataPartition = $invalidDataPartition;
  }
  
  public function getInvalidDataPartition()
  {
    return $this->invalidDataPartition;
  }
  
  public function setIssue($issue)
  {
    $this->issue = $issue;
  }
  
  public function getIssue()
  {
    return $this->issue;
  }
  
  public function setLake($lake)
  {
    $this->lake = $lake;
  }
  
  public function getLake()
  {
    return $this->lake;
  }
  
  public function setMissingData(GoogleCloudDataplexV1ActionMissingData $missingData)
  {
    $this->missingData = $missingData;
  }
  
  public function getMissingData()
  {
    return $this->missingData;
  }
  
  public function setMissingResource(GoogleCloudDataplexV1ActionMissingResource $missingResource)
  {
    $this->missingResource = $missingResource;
  }
  
  public function getMissingResource()
  {
    return $this->missingResource;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setUnauthorizedResource(GoogleCloudDataplexV1ActionUnauthorizedResource $unauthorizedResource)
  {
    $this->unauthorizedResource = $unauthorizedResource;
  }
  
  public function getUnauthorizedResource()
  {
    return $this->unauthorizedResource;
  }
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(GoogleCloudDataplexV1Action::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1Action');
