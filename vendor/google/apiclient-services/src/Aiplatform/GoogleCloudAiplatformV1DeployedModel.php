<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1DeployedModel extends \Google\Model
{
  protected $automaticResourcesType = GoogleCloudAiplatformV1AutomaticResources::class;
  protected $automaticResourcesDataType = '';
  
  public $checkpointId;
  
  public $createTime;
  protected $dedicatedResourcesType = GoogleCloudAiplatformV1DedicatedResources::class;
  protected $dedicatedResourcesDataType = '';
  
  public $disableContainerLogging;
  
  public $disableExplanations;
  
  public $displayName;
  
  public $enableAccessLogging;
  protected $explanationSpecType = GoogleCloudAiplatformV1ExplanationSpec::class;
  protected $explanationSpecDataType = '';
  protected $fasterDeploymentConfigType = GoogleCloudAiplatformV1FasterDeploymentConfig::class;
  protected $fasterDeploymentConfigDataType = '';
  
  public $gdcConnectedModel;
  
  public $id;
  
  public $model;
  
  public $modelVersionId;
  protected $privateEndpointsType = GoogleCloudAiplatformV1PrivateEndpoints::class;
  protected $privateEndpointsDataType = '';
  
  public $serviceAccount;
  
  public $sharedResources;
  protected $speculativeDecodingSpecType = GoogleCloudAiplatformV1SpeculativeDecodingSpec::class;
  protected $speculativeDecodingSpecDataType = '';
  protected $statusType = GoogleCloudAiplatformV1DeployedModelStatus::class;
  protected $statusDataType = '';
  
  public $systemLabels;

  
  public function setAutomaticResources(GoogleCloudAiplatformV1AutomaticResources $automaticResources)
  {
    $this->automaticResources = $automaticResources;
  }
  
  public function getAutomaticResources()
  {
    return $this->automaticResources;
  }
  
  public function setCheckpointId($checkpointId)
  {
    $this->checkpointId = $checkpointId;
  }
  
  public function getCheckpointId()
  {
    return $this->checkpointId;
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
  
  public function setDisableContainerLogging($disableContainerLogging)
  {
    $this->disableContainerLogging = $disableContainerLogging;
  }
  
  public function getDisableContainerLogging()
  {
    return $this->disableContainerLogging;
  }
  
  public function setDisableExplanations($disableExplanations)
  {
    $this->disableExplanations = $disableExplanations;
  }
  
  public function getDisableExplanations()
  {
    return $this->disableExplanations;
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
  
  public function setExplanationSpec(GoogleCloudAiplatformV1ExplanationSpec $explanationSpec)
  {
    $this->explanationSpec = $explanationSpec;
  }
  
  public function getExplanationSpec()
  {
    return $this->explanationSpec;
  }
  
  public function setFasterDeploymentConfig(GoogleCloudAiplatformV1FasterDeploymentConfig $fasterDeploymentConfig)
  {
    $this->fasterDeploymentConfig = $fasterDeploymentConfig;
  }
  
  public function getFasterDeploymentConfig()
  {
    return $this->fasterDeploymentConfig;
  }
  
  public function setGdcConnectedModel($gdcConnectedModel)
  {
    $this->gdcConnectedModel = $gdcConnectedModel;
  }
  
  public function getGdcConnectedModel()
  {
    return $this->gdcConnectedModel;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setModel($model)
  {
    $this->model = $model;
  }
  
  public function getModel()
  {
    return $this->model;
  }
  
  public function setModelVersionId($modelVersionId)
  {
    $this->modelVersionId = $modelVersionId;
  }
  
  public function getModelVersionId()
  {
    return $this->modelVersionId;
  }
  
  public function setPrivateEndpoints(GoogleCloudAiplatformV1PrivateEndpoints $privateEndpoints)
  {
    $this->privateEndpoints = $privateEndpoints;
  }
  
  public function getPrivateEndpoints()
  {
    return $this->privateEndpoints;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setSharedResources($sharedResources)
  {
    $this->sharedResources = $sharedResources;
  }
  
  public function getSharedResources()
  {
    return $this->sharedResources;
  }
  
  public function setSpeculativeDecodingSpec(GoogleCloudAiplatformV1SpeculativeDecodingSpec $speculativeDecodingSpec)
  {
    $this->speculativeDecodingSpec = $speculativeDecodingSpec;
  }
  
  public function getSpeculativeDecodingSpec()
  {
    return $this->speculativeDecodingSpec;
  }
  
  public function setStatus(GoogleCloudAiplatformV1DeployedModelStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setSystemLabels($systemLabels)
  {
    $this->systemLabels = $systemLabels;
  }
  
  public function getSystemLabels()
  {
    return $this->systemLabels;
  }
}


class_alias(GoogleCloudAiplatformV1DeployedModel::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DeployedModel');
