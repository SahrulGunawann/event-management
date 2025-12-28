<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ModelDeploymentMonitoringObjectiveConfig extends \Google\Model
{
  
  public $deployedModelId;
  protected $objectiveConfigType = GoogleCloudAiplatformV1ModelMonitoringObjectiveConfig::class;
  protected $objectiveConfigDataType = '';

  
  public function setDeployedModelId($deployedModelId)
  {
    $this->deployedModelId = $deployedModelId;
  }
  
  public function getDeployedModelId()
  {
    return $this->deployedModelId;
  }
  
  public function setObjectiveConfig(GoogleCloudAiplatformV1ModelMonitoringObjectiveConfig $objectiveConfig)
  {
    $this->objectiveConfig = $objectiveConfig;
  }
  
  public function getObjectiveConfig()
  {
    return $this->objectiveConfig;
  }
}


class_alias(GoogleCloudAiplatformV1ModelDeploymentMonitoringObjectiveConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ModelDeploymentMonitoringObjectiveConfig');
