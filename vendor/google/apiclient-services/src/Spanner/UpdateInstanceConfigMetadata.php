<?php


namespace Google\Service\Spanner;

class UpdateInstanceConfigMetadata extends \Google\Model
{
  
  public $cancelTime;
  protected $instanceConfigType = InstanceConfig::class;
  protected $instanceConfigDataType = '';
  protected $progressType = InstanceOperationProgress::class;
  protected $progressDataType = '';

  
  public function setCancelTime($cancelTime)
  {
    $this->cancelTime = $cancelTime;
  }
  
  public function getCancelTime()
  {
    return $this->cancelTime;
  }
  
  public function setInstanceConfig(InstanceConfig $instanceConfig)
  {
    $this->instanceConfig = $instanceConfig;
  }
  
  public function getInstanceConfig()
  {
    return $this->instanceConfig;
  }
  
  public function setProgress(InstanceOperationProgress $progress)
  {
    $this->progress = $progress;
  }
  
  public function getProgress()
  {
    return $this->progress;
  }
}


class_alias(UpdateInstanceConfigMetadata::class, 'Google_Service_Spanner_UpdateInstanceConfigMetadata');
