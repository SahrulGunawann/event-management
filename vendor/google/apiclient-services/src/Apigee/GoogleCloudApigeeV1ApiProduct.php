<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ApiProduct extends \Google\Collection
{
  
  public const QUOTA_COUNTER_SCOPE_QUOTA_COUNTER_SCOPE_UNSPECIFIED = 'QUOTA_COUNTER_SCOPE_UNSPECIFIED';
  
  public const QUOTA_COUNTER_SCOPE_PROXY = 'PROXY';
  
  public const QUOTA_COUNTER_SCOPE_OPERATION = 'OPERATION';
  
  public const QUOTA_COUNTER_SCOPE_PRODUCT = 'PRODUCT';
  protected $collection_key = 'scopes';
  
  public $apiResources;
  
  public $approvalType;
  protected $attributesType = GoogleCloudApigeeV1Attribute::class;
  protected $attributesDataType = 'array';
  
  public $createdAt;
  
  public $description;
  
  public $displayName;
  
  public $environments;
  protected $graphqlOperationGroupType = GoogleCloudApigeeV1GraphQLOperationGroup::class;
  protected $graphqlOperationGroupDataType = '';
  protected $grpcOperationGroupType = GoogleCloudApigeeV1GrpcOperationGroup::class;
  protected $grpcOperationGroupDataType = '';
  
  public $lastModifiedAt;
  protected $llmOperationGroupType = GoogleCloudApigeeV1LlmOperationGroup::class;
  protected $llmOperationGroupDataType = '';
  
  public $llmQuota;
  
  public $llmQuotaInterval;
  
  public $llmQuotaTimeUnit;
  
  public $name;
  protected $operationGroupType = GoogleCloudApigeeV1OperationGroup::class;
  protected $operationGroupDataType = '';
  
  public $proxies;
  
  public $quota;
  
  public $quotaCounterScope;
  
  public $quotaInterval;
  
  public $quotaTimeUnit;
  
  public $scopes;
  
  public $space;

  
  public function setApiResources($apiResources)
  {
    $this->apiResources = $apiResources;
  }
  
  public function getApiResources()
  {
    return $this->apiResources;
  }
  
  public function setApprovalType($approvalType)
  {
    $this->approvalType = $approvalType;
  }
  
  public function getApprovalType()
  {
    return $this->approvalType;
  }
  
  public function setAttributes($attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setCreatedAt($createdAt)
  {
    $this->createdAt = $createdAt;
  }
  
  public function getCreatedAt()
  {
    return $this->createdAt;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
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
  
  public function setGraphqlOperationGroup(GoogleCloudApigeeV1GraphQLOperationGroup $graphqlOperationGroup)
  {
    $this->graphqlOperationGroup = $graphqlOperationGroup;
  }
  
  public function getGraphqlOperationGroup()
  {
    return $this->graphqlOperationGroup;
  }
  
  public function setGrpcOperationGroup(GoogleCloudApigeeV1GrpcOperationGroup $grpcOperationGroup)
  {
    $this->grpcOperationGroup = $grpcOperationGroup;
  }
  
  public function getGrpcOperationGroup()
  {
    return $this->grpcOperationGroup;
  }
  
  public function setLastModifiedAt($lastModifiedAt)
  {
    $this->lastModifiedAt = $lastModifiedAt;
  }
  
  public function getLastModifiedAt()
  {
    return $this->lastModifiedAt;
  }
  
  public function setLlmOperationGroup(GoogleCloudApigeeV1LlmOperationGroup $llmOperationGroup)
  {
    $this->llmOperationGroup = $llmOperationGroup;
  }
  
  public function getLlmOperationGroup()
  {
    return $this->llmOperationGroup;
  }
  
  public function setLlmQuota($llmQuota)
  {
    $this->llmQuota = $llmQuota;
  }
  
  public function getLlmQuota()
  {
    return $this->llmQuota;
  }
  
  public function setLlmQuotaInterval($llmQuotaInterval)
  {
    $this->llmQuotaInterval = $llmQuotaInterval;
  }
  
  public function getLlmQuotaInterval()
  {
    return $this->llmQuotaInterval;
  }
  
  public function setLlmQuotaTimeUnit($llmQuotaTimeUnit)
  {
    $this->llmQuotaTimeUnit = $llmQuotaTimeUnit;
  }
  
  public function getLlmQuotaTimeUnit()
  {
    return $this->llmQuotaTimeUnit;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOperationGroup(GoogleCloudApigeeV1OperationGroup $operationGroup)
  {
    $this->operationGroup = $operationGroup;
  }
  
  public function getOperationGroup()
  {
    return $this->operationGroup;
  }
  
  public function setProxies($proxies)
  {
    $this->proxies = $proxies;
  }
  
  public function getProxies()
  {
    return $this->proxies;
  }
  
  public function setQuota($quota)
  {
    $this->quota = $quota;
  }
  
  public function getQuota()
  {
    return $this->quota;
  }
  
  public function setQuotaCounterScope($quotaCounterScope)
  {
    $this->quotaCounterScope = $quotaCounterScope;
  }
  
  public function getQuotaCounterScope()
  {
    return $this->quotaCounterScope;
  }
  
  public function setQuotaInterval($quotaInterval)
  {
    $this->quotaInterval = $quotaInterval;
  }
  
  public function getQuotaInterval()
  {
    return $this->quotaInterval;
  }
  
  public function setQuotaTimeUnit($quotaTimeUnit)
  {
    $this->quotaTimeUnit = $quotaTimeUnit;
  }
  
  public function getQuotaTimeUnit()
  {
    return $this->quotaTimeUnit;
  }
  
  public function setScopes($scopes)
  {
    $this->scopes = $scopes;
  }
  
  public function getScopes()
  {
    return $this->scopes;
  }
  
  public function setSpace($space)
  {
    $this->space = $space;
  }
  
  public function getSpace()
  {
    return $this->space;
  }
}


class_alias(GoogleCloudApigeeV1ApiProduct::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ApiProduct');
