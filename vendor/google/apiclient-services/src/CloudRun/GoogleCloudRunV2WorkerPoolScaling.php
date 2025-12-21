<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2WorkerPoolScaling extends \Google\Model
{
  
  public $manualInstanceCount;

  
  public function setManualInstanceCount($manualInstanceCount)
  {
    $this->manualInstanceCount = $manualInstanceCount;
  }
  
  public function getManualInstanceCount()
  {
    return $this->manualInstanceCount;
  }
}


class_alias(GoogleCloudRunV2WorkerPoolScaling::class, 'Google_Service_CloudRun_GoogleCloudRunV2WorkerPoolScaling');
