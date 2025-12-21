<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ApiProxyRevision extends \Google\Collection
{
  protected $collection_key = 'teams';
  
  public $archive;
  
  public $basepaths;
  protected $configurationVersionType = GoogleCloudApigeeV1ConfigVersion::class;
  protected $configurationVersionDataType = '';
  
  public $contextInfo;
  
  public $createdAt;
  
  public $description;
  
  public $displayName;
  
  public $entityMetaDataAsProperties;
  
  public $hasExtensiblePolicy;
  
  public $integrationEndpoints;
  
  public $lastModifiedAt;
  
  public $name;
  
  public $policies;
  
  public $proxies;
  
  public $proxyEndpoints;
  protected $resourceFilesType = GoogleCloudApigeeV1ResourceFiles::class;
  protected $resourceFilesDataType = '';
  
  public $resources;
  
  public $revision;
  
  public $sharedFlows;
  
  public $spec;
  
  public $targetEndpoints;
  
  public $targetServers;
  
  public $targets;
  
  public $teams;
  
  public $type;

  
  public function setArchive($archive)
  {
    $this->archive = $archive;
  }
  
  public function getArchive()
  {
    return $this->archive;
  }
  
  public function setBasepaths($basepaths)
  {
    $this->basepaths = $basepaths;
  }
  
  public function getBasepaths()
  {
    return $this->basepaths;
  }
  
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
  
  public function setHasExtensiblePolicy($hasExtensiblePolicy)
  {
    $this->hasExtensiblePolicy = $hasExtensiblePolicy;
  }
  
  public function getHasExtensiblePolicy()
  {
    return $this->hasExtensiblePolicy;
  }
  
  public function setIntegrationEndpoints($integrationEndpoints)
  {
    $this->integrationEndpoints = $integrationEndpoints;
  }
  
  public function getIntegrationEndpoints()
  {
    return $this->integrationEndpoints;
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
  
  public function setProxies($proxies)
  {
    $this->proxies = $proxies;
  }
  
  public function getProxies()
  {
    return $this->proxies;
  }
  
  public function setProxyEndpoints($proxyEndpoints)
  {
    $this->proxyEndpoints = $proxyEndpoints;
  }
  
  public function getProxyEndpoints()
  {
    return $this->proxyEndpoints;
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
  
  public function setSpec($spec)
  {
    $this->spec = $spec;
  }
  
  public function getSpec()
  {
    return $this->spec;
  }
  
  public function setTargetEndpoints($targetEndpoints)
  {
    $this->targetEndpoints = $targetEndpoints;
  }
  
  public function getTargetEndpoints()
  {
    return $this->targetEndpoints;
  }
  
  public function setTargetServers($targetServers)
  {
    $this->targetServers = $targetServers;
  }
  
  public function getTargetServers()
  {
    return $this->targetServers;
  }
  
  public function setTargets($targets)
  {
    $this->targets = $targets;
  }
  
  public function getTargets()
  {
    return $this->targets;
  }
  
  public function setTeams($teams)
  {
    $this->teams = $teams;
  }
  
  public function getTeams()
  {
    return $this->teams;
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


class_alias(GoogleCloudApigeeV1ApiProxyRevision::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ApiProxyRevision');
