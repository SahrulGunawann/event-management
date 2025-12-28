<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1Model extends \Google\Collection
{
  protected $collection_key = 'versionAliases';
  
  public $artifactUri;
  protected $baseModelSourceType = GoogleCloudAiplatformV1ModelBaseModelSource::class;
  protected $baseModelSourceDataType = '';
  protected $checkpointsType = GoogleCloudAiplatformV1Checkpoint::class;
  protected $checkpointsDataType = 'array';
  protected $containerSpecType = GoogleCloudAiplatformV1ModelContainerSpec::class;
  protected $containerSpecDataType = '';
  
  public $createTime;
  protected $dataStatsType = GoogleCloudAiplatformV1ModelDataStats::class;
  protected $dataStatsDataType = '';
  
  public $defaultCheckpointId;
  protected $deployedModelsType = GoogleCloudAiplatformV1DeployedModelRef::class;
  protected $deployedModelsDataType = 'array';
  
  public $description;
  
  public $displayName;
  protected $encryptionSpecType = GoogleCloudAiplatformV1EncryptionSpec::class;
  protected $encryptionSpecDataType = '';
  
  public $etag;
  protected $explanationSpecType = GoogleCloudAiplatformV1ExplanationSpec::class;
  protected $explanationSpecDataType = '';
  
  public $labels;
  
  public $metadata;
  
  public $metadataArtifact;
  
  public $metadataSchemaUri;
  protected $modelSourceInfoType = GoogleCloudAiplatformV1ModelSourceInfo::class;
  protected $modelSourceInfoDataType = '';
  
  public $name;
  protected $originalModelInfoType = GoogleCloudAiplatformV1ModelOriginalModelInfo::class;
  protected $originalModelInfoDataType = '';
  
  public $pipelineJob;
  protected $predictSchemataType = GoogleCloudAiplatformV1PredictSchemata::class;
  protected $predictSchemataDataType = '';
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $supportedDeploymentResourcesTypes;
  protected $supportedExportFormatsType = GoogleCloudAiplatformV1ModelExportFormat::class;
  protected $supportedExportFormatsDataType = 'array';
  
  public $supportedInputStorageFormats;
  
  public $supportedOutputStorageFormats;
  
  public $trainingPipeline;
  
  public $updateTime;
  
  public $versionAliases;
  
  public $versionCreateTime;
  
  public $versionDescription;
  
  public $versionId;
  
  public $versionUpdateTime;

  
  public function setArtifactUri($artifactUri)
  {
    $this->artifactUri = $artifactUri;
  }
  
  public function getArtifactUri()
  {
    return $this->artifactUri;
  }
  
  public function setBaseModelSource(GoogleCloudAiplatformV1ModelBaseModelSource $baseModelSource)
  {
    $this->baseModelSource = $baseModelSource;
  }
  
  public function getBaseModelSource()
  {
    return $this->baseModelSource;
  }
  
  public function setCheckpoints($checkpoints)
  {
    $this->checkpoints = $checkpoints;
  }
  
  public function getCheckpoints()
  {
    return $this->checkpoints;
  }
  
  public function setContainerSpec(GoogleCloudAiplatformV1ModelContainerSpec $containerSpec)
  {
    $this->containerSpec = $containerSpec;
  }
  
  public function getContainerSpec()
  {
    return $this->containerSpec;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDataStats(GoogleCloudAiplatformV1ModelDataStats $dataStats)
  {
    $this->dataStats = $dataStats;
  }
  
  public function getDataStats()
  {
    return $this->dataStats;
  }
  
  public function setDefaultCheckpointId($defaultCheckpointId)
  {
    $this->defaultCheckpointId = $defaultCheckpointId;
  }
  
  public function getDefaultCheckpointId()
  {
    return $this->defaultCheckpointId;
  }
  
  public function setDeployedModels($deployedModels)
  {
    $this->deployedModels = $deployedModels;
  }
  
  public function getDeployedModels()
  {
    return $this->deployedModels;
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
  
  public function setEncryptionSpec(GoogleCloudAiplatformV1EncryptionSpec $encryptionSpec)
  {
    $this->encryptionSpec = $encryptionSpec;
  }
  
  public function getEncryptionSpec()
  {
    return $this->encryptionSpec;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setExplanationSpec(GoogleCloudAiplatformV1ExplanationSpec $explanationSpec)
  {
    $this->explanationSpec = $explanationSpec;
  }
  
  public function getExplanationSpec()
  {
    return $this->explanationSpec;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setMetadataArtifact($metadataArtifact)
  {
    $this->metadataArtifact = $metadataArtifact;
  }
  
  public function getMetadataArtifact()
  {
    return $this->metadataArtifact;
  }
  
  public function setMetadataSchemaUri($metadataSchemaUri)
  {
    $this->metadataSchemaUri = $metadataSchemaUri;
  }
  
  public function getMetadataSchemaUri()
  {
    return $this->metadataSchemaUri;
  }
  
  public function setModelSourceInfo(GoogleCloudAiplatformV1ModelSourceInfo $modelSourceInfo)
  {
    $this->modelSourceInfo = $modelSourceInfo;
  }
  
  public function getModelSourceInfo()
  {
    return $this->modelSourceInfo;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOriginalModelInfo(GoogleCloudAiplatformV1ModelOriginalModelInfo $originalModelInfo)
  {
    $this->originalModelInfo = $originalModelInfo;
  }
  
  public function getOriginalModelInfo()
  {
    return $this->originalModelInfo;
  }
  
  public function setPipelineJob($pipelineJob)
  {
    $this->pipelineJob = $pipelineJob;
  }
  
  public function getPipelineJob()
  {
    return $this->pipelineJob;
  }
  
  public function setPredictSchemata(GoogleCloudAiplatformV1PredictSchemata $predictSchemata)
  {
    $this->predictSchemata = $predictSchemata;
  }
  
  public function getPredictSchemata()
  {
    return $this->predictSchemata;
  }
  
  public function setSatisfiesPzi($satisfiesPzi)
  {
    $this->satisfiesPzi = $satisfiesPzi;
  }
  
  public function getSatisfiesPzi()
  {
    return $this->satisfiesPzi;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
  }
  
  public function setSupportedDeploymentResourcesTypes($supportedDeploymentResourcesTypes)
  {
    $this->supportedDeploymentResourcesTypes = $supportedDeploymentResourcesTypes;
  }
  
  public function getSupportedDeploymentResourcesTypes()
  {
    return $this->supportedDeploymentResourcesTypes;
  }
  
  public function setSupportedExportFormats($supportedExportFormats)
  {
    $this->supportedExportFormats = $supportedExportFormats;
  }
  
  public function getSupportedExportFormats()
  {
    return $this->supportedExportFormats;
  }
  
  public function setSupportedInputStorageFormats($supportedInputStorageFormats)
  {
    $this->supportedInputStorageFormats = $supportedInputStorageFormats;
  }
  
  public function getSupportedInputStorageFormats()
  {
    return $this->supportedInputStorageFormats;
  }
  
  public function setSupportedOutputStorageFormats($supportedOutputStorageFormats)
  {
    $this->supportedOutputStorageFormats = $supportedOutputStorageFormats;
  }
  
  public function getSupportedOutputStorageFormats()
  {
    return $this->supportedOutputStorageFormats;
  }
  
  public function setTrainingPipeline($trainingPipeline)
  {
    $this->trainingPipeline = $trainingPipeline;
  }
  
  public function getTrainingPipeline()
  {
    return $this->trainingPipeline;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setVersionAliases($versionAliases)
  {
    $this->versionAliases = $versionAliases;
  }
  
  public function getVersionAliases()
  {
    return $this->versionAliases;
  }
  
  public function setVersionCreateTime($versionCreateTime)
  {
    $this->versionCreateTime = $versionCreateTime;
  }
  
  public function getVersionCreateTime()
  {
    return $this->versionCreateTime;
  }
  
  public function setVersionDescription($versionDescription)
  {
    $this->versionDescription = $versionDescription;
  }
  
  public function getVersionDescription()
  {
    return $this->versionDescription;
  }
  
  public function setVersionId($versionId)
  {
    $this->versionId = $versionId;
  }
  
  public function getVersionId()
  {
    return $this->versionId;
  }
  
  public function setVersionUpdateTime($versionUpdateTime)
  {
    $this->versionUpdateTime = $versionUpdateTime;
  }
  
  public function getVersionUpdateTime()
  {
    return $this->versionUpdateTime;
  }
}


class_alias(GoogleCloudAiplatformV1Model::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1Model');
