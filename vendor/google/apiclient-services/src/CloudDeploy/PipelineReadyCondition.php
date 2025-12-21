<?php


namespace Google\Service\CloudDeploy;

class PipelineReadyCondition extends \Google\Model
{
  
  public $status;
  
  public $updateTime;

  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(PipelineReadyCondition::class, 'Google_Service_CloudDeploy_PipelineReadyCondition');
