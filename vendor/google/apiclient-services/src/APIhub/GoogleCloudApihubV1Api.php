<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1Api extends \Google\Collection
{
  protected $collection_key = 'versions';
  protected $apiFunctionalRequirementsType = GoogleCloudApihubV1AttributeValues::class;
  protected $apiFunctionalRequirementsDataType = '';
  protected $apiRequirementsType = GoogleCloudApihubV1AttributeValues::class;
  protected $apiRequirementsDataType = '';
  protected $apiStyleType = GoogleCloudApihubV1AttributeValues::class;
  protected $apiStyleDataType = '';
  protected $apiTechnicalRequirementsType = GoogleCloudApihubV1AttributeValues::class;
  protected $apiTechnicalRequirementsDataType = '';
  protected $attributesType = GoogleCloudApihubV1AttributeValues::class;
  protected $attributesDataType = 'map';
  protected $businessUnitType = GoogleCloudApihubV1AttributeValues::class;
  protected $businessUnitDataType = '';
  
  public $createTime;
  
  public $description;
  
  public $displayName;
  protected $documentationType = GoogleCloudApihubV1Documentation::class;
  protected $documentationDataType = '';
  
  public $fingerprint;
  protected $maturityLevelType = GoogleCloudApihubV1AttributeValues::class;
  protected $maturityLevelDataType = '';
  
  public $name;
  protected $ownerType = GoogleCloudApihubV1Owner::class;
  protected $ownerDataType = '';
  
  public $selectedVersion;
  protected $sourceMetadataType = GoogleCloudApihubV1SourceMetadata::class;
  protected $sourceMetadataDataType = 'array';
  protected $targetUserType = GoogleCloudApihubV1AttributeValues::class;
  protected $targetUserDataType = '';
  protected $teamType = GoogleCloudApihubV1AttributeValues::class;
  protected $teamDataType = '';
  
  public $updateTime;
  
  public $versions;

  
  public function setApiFunctionalRequirements(GoogleCloudApihubV1AttributeValues $apiFunctionalRequirements)
  {
    $this->apiFunctionalRequirements = $apiFunctionalRequirements;
  }
  
  public function getApiFunctionalRequirements()
  {
    return $this->apiFunctionalRequirements;
  }
  
  public function setApiRequirements(GoogleCloudApihubV1AttributeValues $apiRequirements)
  {
    $this->apiRequirements = $apiRequirements;
  }
  
  public function getApiRequirements()
  {
    return $this->apiRequirements;
  }
  
  public function setApiStyle(GoogleCloudApihubV1AttributeValues $apiStyle)
  {
    $this->apiStyle = $apiStyle;
  }
  
  public function getApiStyle()
  {
    return $this->apiStyle;
  }
  
  public function setApiTechnicalRequirements(GoogleCloudApihubV1AttributeValues $apiTechnicalRequirements)
  {
    $this->apiTechnicalRequirements = $apiTechnicalRequirements;
  }
  
  public function getApiTechnicalRequirements()
  {
    return $this->apiTechnicalRequirements;
  }
  
  public function setAttributes($attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setBusinessUnit(GoogleCloudApihubV1AttributeValues $businessUnit)
  {
    $this->businessUnit = $businessUnit;
  }
  
  public function getBusinessUnit()
  {
    return $this->businessUnit;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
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
  
  public function setFingerprint($fingerprint)
  {
    $this->fingerprint = $fingerprint;
  }
  
  public function getFingerprint()
  {
    return $this->fingerprint;
  }
  
  public function setMaturityLevel(GoogleCloudApihubV1AttributeValues $maturityLevel)
  {
    $this->maturityLevel = $maturityLevel;
  }
  
  public function getMaturityLevel()
  {
    return $this->maturityLevel;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOwner(GoogleCloudApihubV1Owner $owner)
  {
    $this->owner = $owner;
  }
  
  public function getOwner()
  {
    return $this->owner;
  }
  
  public function setSelectedVersion($selectedVersion)
  {
    $this->selectedVersion = $selectedVersion;
  }
  
  public function getSelectedVersion()
  {
    return $this->selectedVersion;
  }
  
  public function setSourceMetadata($sourceMetadata)
  {
    $this->sourceMetadata = $sourceMetadata;
  }
  
  public function getSourceMetadata()
  {
    return $this->sourceMetadata;
  }
  
  public function setTargetUser(GoogleCloudApihubV1AttributeValues $targetUser)
  {
    $this->targetUser = $targetUser;
  }
  
  public function getTargetUser()
  {
    return $this->targetUser;
  }
  
  public function setTeam(GoogleCloudApihubV1AttributeValues $team)
  {
    $this->team = $team;
  }
  
  public function getTeam()
  {
    return $this->team;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setVersions($versions)
  {
    $this->versions = $versions;
  }
  
  public function getVersions()
  {
    return $this->versions;
  }
}


class_alias(GoogleCloudApihubV1Api::class, 'Google_Service_APIhub_GoogleCloudApihubV1Api');
