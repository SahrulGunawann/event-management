<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1DeployedIndex extends \Google\Collection
{
  
  public const DEPLOYMENT_TIER_DEPLOYMENT_TIER_UNSPECIFIED = 'DEPLOYMENT_TIER_UNSPECIFIED';
  
  public const DEPLOYMENT_TIER_STORAGE = 'STORAGE';
  protected $collection_key = 'reservedIpRanges';
  protected $automaticResourcesType = GoogleCloudAiplatformV1AutomaticResources::class;
  protected $automaticResourcesDataType = '';
  
  public $createTime;
  protected $dedicatedResourcesType = GoogleCloudAiplatformV1DedicatedResources::class;
  protected $dedicatedResourcesDataType = '';
  protected $deployedIndexAuthConfigType = GoogleCloudAiplatformV1DeployedIndexAuthConfig::class;
  protected $deployedIndexAuthConfigDataType = '';
  
  public $deploymentGroup;
  
  public $deploymentTier;
  
  public $displayName;
  
  public $enableAccessLogging;
  
  public $enableDatapointUpsertLogging;
  
  public $id;
  
  public $index;
  
  public $indexSyncTime;
  protected $privateEndpointsType = GoogleCloudAiplatformV1IndexPrivateEndpoints::class;
  protected $privateEndpointsDataType = '';
  protected $pscAutomationConfigsType = GoogleCloudAiplatformV1PSCAutomationConfig::class;
  protected $pscAutomationConfigsDataType = 'array';
  
  public $reservedIpRanges;

  
  public function setAutomaticResources(GoogleCloudAiplatformV1AutomaticResources $automaticResources)
  {
    $this->automaticResources = $automaticResources;
  }
  
  public function getAutomaticResources()
  {
    return $this->automaticResources;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDedicatedResources(GoogleCloudAiplatformV1DedicatedResources $dedicatedResources)
  {
    $this->dedicatedResources = $dedicatedResources;
  }
  
  public function getDedicatedResources()
  {
    return $this->dedicatedResources;
  }
  
  public function setDeployedIndexAuthConfig(GoogleCloudAiplatformV1DeployedIndexAuthConfig $deployedIndexAuthConfig)
  {
    $this->deployedIndexAuthConfig = $deployedIndexAuthConfig;
  }
  
  public function getDeployedIndexAuthConfig()
  {
    return $this->deployedIndexAuthConfig;
  }
  
  public function setDeploymentGroup($deploymentGroup)
  {
    $this->deploymentGroup = $deploymentGroup;
  }
  
  public function getDeploymentGroup()
  {
    return $this->deploymentGroup;
  }
  
  public function setDeploymentTier($deploymentTier)
  {
    $this->deploymentTier = $deploymentTier;
  }
  
  public function getDeploymentTier()
  {
    return $this->deploymentTier;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEnableAccessLogging($enableAccessLogging)
  {
    $this->enableAccessLogging = $enableAccessLogging;
  }
  
  public function getEnableAccessLogging()
  {
    return $this->enableAccessLogging;
  }
  
  public function setEnableDatapointUpsertLogging($enableDatapointUpsertLogging)
  {
    $this->enableDatapointUpsertLogging = $enableDatapointUpsertLogging;
  }
  
  public function getEnableDatapointUpsertLogging()
  {
    return $this->enableDatapointUpsertLogging;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setIndex($index)
  {
    $this->index = $index;
  }
  
  public function getIndex()
  {
    return $this->index;
  }
  
  public function setIndexSyncTime($indexSyncTime)
  {
    $this->indexSyncTime = $indexSyncTime;
  }
  
  public function getIndexSyncTime()
  {
    return $this->indexSyncTime;
  }
  
  public function setPrivateEndpoints(GoogleCloudAiplatformV1IndexPrivateEndpoints $privateEndpoints)
  {
    $this->privateEndpoints = $privateEndpoints;
  }
  
  public function getPrivateEndpoints()
  {
    return $this->privateEndpoints;
  }
  
  public function setPscAutomationConfigs($pscAutomationConfigs)
  {
    $this->pscAutomationConfigs = $pscAutomationConfigs;
  }
  
  public function getPscAutomationConfigs()
  {
    return $this->pscAutomationConfigs;
  }
  
  public function setReservedIpRanges($reservedIpRanges)
  {
    $this->reservedIpRanges = $reservedIpRanges;
  }
  
  public function getReservedIpRanges()
  {
    return $this->reservedIpRanges;
  }
}


class_alias(GoogleCloudAiplatformV1DeployedIndex::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DeployedIndex');
