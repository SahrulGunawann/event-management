<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1Deployment extends \Google\Collection
{
  protected $collection_key = 'sourceMetadata';
  
  public $apiVersions;
  protected $attributesType = GoogleCloudApihubV1AttributeValues::class;
  protected $attributesDataType = 'map';
  
  public $createTime;
  protected $deploymentTypeType = GoogleCloudApihubV1AttributeValues::class;
  protected $deploymentTypeDataType = '';
  
  public $description;
  
  public $displayName;
  protected $documentationType = GoogleCloudApihubV1Documentation::class;
  protected $documentationDataType = '';
  
  public $endpoints;
  protected $environmentType = GoogleCloudApihubV1AttributeValues::class;
  protected $environmentDataType = '';
  protected $managementUrlType = GoogleCloudApihubV1AttributeValues::class;
  protected $managementUrlDataType = '';
  
  public $name;
  
  public $resourceUri;
  protected $sloType = GoogleCloudApihubV1AttributeValues::class;
  protected $sloDataType = '';
  
  public $sourceEnvironment;
  protected $sourceMetadataType = GoogleCloudApihubV1SourceMetadata::class;
  protected $sourceMetadataDataType = 'array';
  
  public $sourceProject;
  protected $sourceUriType = GoogleCloudApihubV1AttributeValues::class;
  protected $sourceUriDataType = '';
  
  public $updateTime;

  
  public function setApiVersions($apiVersions)
  {
    $this->apiVersions = $apiVersions;
  }
  
  public function getApiVersions()
  {
    return $this->apiVersions;
  }
  
  public function setAttributes($attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDeploymentType(GoogleCloudApihubV1AttributeValues $deploymentType)
  {
    $this->deploymentType = $deploymentType;
  }
  
  public function getDeploymentType()
  {
    return $this->deploymentType;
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
  
  public function setDocumentation(GoogleCloudApihubV1Documentation $documentation)
  {
    $this->documentation = $documentation;
  }
  
  public function getDocumentation()
  {
    return $this->documentation;
  }
  
  public function setEndpoints($endpoints)
  {
    $this->endpoints = $endpoints;
  }
  
  public function getEndpoints()
  {
    return $this->endpoints;
  }
  
  public function setEnvironment(GoogleCloudApihubV1AttributeValues $environment)
  {
    $this->environment = $environment;
  }
  
  public function getEnvironment()
  {
    return $this->environment;
  }
  
  public function setManagementUrl(GoogleCloudApihubV1AttributeValues $managementUrl)
  {
    $this->managementUrl = $managementUrl;
  }
  
  public function getManagementUrl()
  {
    return $this->managementUrl;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setResourceUri($resourceUri)
  {
    $this->resourceUri = $resourceUri;
  }
  
  public function getResourceUri()
  {
    return $this->resourceUri;
  }
  
  public function setSlo(GoogleCloudApihubV1AttributeValues $slo)
  {
    $this->slo = $slo;
  }
  
  public function getSlo()
  {
    return $this->slo;
  }
  
  public function setSourceEnvironment($sourceEnvironment)
  {
    $this->sourceEnvironment = $sourceEnvironment;
  }
  
  public function getSourceEnvironment()
  {
    return $this->sourceEnvironment;
  }
  
  public function setSourceMetadata($sourceMetadata)
  {
    $this->sourceMetadata = $sourceMetadata;
  }
  
  public function getSourceMetadata()
  {
    return $this->sourceMetadata;
  }
  
  public function setSourceProject($sourceProject)
  {
    $this->sourceProject = $sourceProject;
  }
  
  public function getSourceProject()
  {
    return $this->sourceProject;
  }
  
  public function setSourceUri(GoogleCloudApihubV1AttributeValues $sourceUri)
  {
    $this->sourceUri = $sourceUri;
  }
  
  public function getSourceUri()
  {
    return $this->sourceUri;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudApihubV1Deployment::class, 'Google_Service_APIhub_GoogleCloudApihubV1Deployment');
