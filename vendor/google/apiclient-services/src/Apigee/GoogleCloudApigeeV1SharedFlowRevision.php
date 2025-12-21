<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1SharedFlowRevision extends \Google\Collection
{
  protected $collection_key = 'sharedFlows';
  protected $configurationVersionType = GoogleCloudApigeeV1ConfigVersion::class;
  protected $configurationVersionDataType = '';
  
  public $contextInfo;
  
  public $createdAt;
  
  public $description;
  
  public $displayName;
  
  public $entityMetaDataAsProperties;
  
  public $lastModifiedAt;
  
  public $name;
  
  public $policies;
  protected $resourceFilesType = GoogleCloudApigeeV1ResourceFiles::class;
  protected $resourceFilesDataType = '';
  
  public $resources;
  
  public $revision;
  
  public $sharedFlows;
  
  public $type;

  
  public function setConfigurationVersion(GoogleCloudApigeeV1ConfigVersion $configurationVersion)
  {
    $this->configurationVersion = $configurationVersion;
  }
  
  public function getConfigurationVersion()
  {
    return $this->configurationVersion;
  }
  
  public function setContextInfo($contextInfo)
  {
    $this->contextInfo = $contextInfo;
  }
  
  public function getContextInfo()
  {
    return $this->contextInfo;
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
  
  public function setEntityMetaDataAsProperties($entityMetaDataAsProperties)
  {
    $this->entityMetaDataAsProperties = $entityMetaDataAsProperties;
  }
  
  public function getEntityMetaDataAsProperties()
  {
    return $this->entityMetaDataAsProperties;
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
  
  public function setPolicies($policies)
  {
    $this->policies = $policies;
  }
  
  public function getPolicies()
  {
    return $this->policies;
  }
  
  public function setResourceFiles(GoogleCloudApigeeV1ResourceFiles $resourceFiles)
  {
    $this->resourceFiles = $resourceFiles;
  }
  
  public function getResourceFiles()
  {
    return $this->resourceFiles;
  }
  
  public function setResources($resources)
  {
    $this->resources = $resources;
  }
  
  public function getResources()
  {
    return $this->resources;
  }
  
  public function setRevision($revision)
  {
    $this->revision = $revision;
  }
  
  public function getRevision()
  {
    return $this->revision;
  }
  
  public function setSharedFlows($sharedFlows)
  {
    $this->sharedFlows = $sharedFlows;
  }
  
  public function getSharedFlows()
  {
    return $this->sharedFlows;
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


class_alias(GoogleCloudApigeeV1SharedFlowRevision::class, 'Google_Service_Apigee_GoogleCloudApigeeV1SharedFlowRevision');
