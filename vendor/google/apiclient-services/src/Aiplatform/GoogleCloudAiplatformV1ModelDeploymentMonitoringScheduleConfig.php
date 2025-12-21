<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ModelDeploymentMonitoringScheduleConfig extends \Google\Model
{
  
  public $monitorInterval;
  
  public $monitorWindow;

  
  public function setMonitorInterval($monitorInterval)
  {
    $this->monitorInterval = $monitorInterval;
  }
  
  public function getMonitorInterval()
  {
    return $this->monitorInterval;
  }
  
  public function setMonitorWindow($monitorWindow)
  {
    $this->monitorWindow = $monitorWindow;
  }
  
  public function getMonitorWindow()
  {
    return $this->monitorWindow;
  }
}


class_alias(GoogleCloudAiplatformV1ModelDeploymentMonitoringScheduleConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ModelDeploymentMonitoringScheduleConfig');
