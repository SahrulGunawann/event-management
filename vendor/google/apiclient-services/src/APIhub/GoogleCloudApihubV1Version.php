<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1Version extends \Google\Collection
{
  protected $collection_key = 'specs';
  protected $accreditationType = GoogleCloudApihubV1AttributeValues::class;
  protected $accreditationDataType = '';
  
  public $apiOperations;
  protected $attributesType = GoogleCloudApihubV1AttributeValues::class;
  protected $attributesDataType = 'map';
  protected $complianceType = GoogleCloudApihubV1AttributeValues::class;
  protected $complianceDataType = '';
  
  public $createTime;
  
  public $definitions;
  
  public $deployments;
  
  public $description;
  
  public $displayName;
  protected $documentationType = GoogleCloudApihubV1Documentation::class;
  protected $documentationDataType = '';
  protected $lifecycleType = GoogleCloudApihubV1AttributeValues::class;
  protected $lifecycleDataType = '';
  
  public $name;
  
  public $selectedDeployment;
  protected $sourceMetadataType = GoogleCloudApihubV1SourceMetadata::class;
  protected $sourceMetadataDataType = 'array';
  
  public $specs;
  
  public $updateTime;

  
  public function setAccreditation(GoogleCloudApihubV1AttributeValues $accreditation)
  {
    $this->accreditation = $accreditation;
  }
  
  public function getAccreditation()
  {
    return $this->accreditation;
  }
  
  public function setApiOperations($apiOperations)
  {
    $this->apiOperations = $apiOperations;
  }
  
  public function getApiOperations()
  {
    return $this->apiOperations;
  }
  
  public function setAttributes($attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setCompliance(GoogleCloudApihubV1AttributeValues $compliance)
  {
    $this->compliance = $compliance;
  }
  
  public function getCompliance()
  {
    return $this->compliance;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDefinitions($definitions)
  {
    $this->definitions = $definitions;
  }
  
  public function getDefinitions()
  {
    return $this->definitions;
  }
  
  public function setDeployments($deployments)
  {
    $this->deployments = $deployments;
  }
  
  public function getDeployments()
  {
    return $this->deployments;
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
  
  public function setLifecycle(GoogleCloudApihubV1AttributeValues $lifecycle)
  {
    $this->lifecycle = $lifecycle;
  }
  
  public function getLifecycle()
  {
    return $this->lifecycle;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSelectedDeployment($selectedDeployment)
  {
    $this->selectedDeployment = $selectedDeployment;
  }
  
  public function getSelectedDeployment()
  {
    return $this->selectedDeployment;
  }
  
  public function setSourceMetadata($sourceMetadata)
  {
    $this->sourceMetadata = $sourceMetadata;
  }
  
  public function getSourceMetadata()
  {
    return $this->sourceMetadata;
  }
  
  public function setSpecs($specs)
  {
    $this->specs = $specs;
  }
  
  public function getSpecs()
  {
    return $this->specs;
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


class_alias(GoogleCloudApihubV1Version::class, 'Google_Service_APIhub_GoogleCloudApihubV1Version');
