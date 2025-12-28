<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ModelDeploymentMonitoringJobLatestMonitoringPipelineMetadata extends \Google\Model
{
  
  public $runTime;
  protected $statusType = GoogleRpcStatus::class;
  protected $statusDataType = '';

  
  public function setRunTime($runTime)
  {
    $this->runTime = $runTime;
  }
  
  public function getRunTime()
  {
    return $this->runTime;
  }
  
  public function setStatus(GoogleRpcStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(GoogleCloudAiplatformV1ModelDeploymentMonitoringJobLatestMonitoringPipelineMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ModelDeploymentMonitoringJobLatestMonitoringPipelineMetadata');
