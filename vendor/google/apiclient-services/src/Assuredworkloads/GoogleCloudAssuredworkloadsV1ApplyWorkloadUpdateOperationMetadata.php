<?php


namespace Google\Service\Assuredworkloads;

class GoogleCloudAssuredworkloadsV1ApplyWorkloadUpdateOperationMetadata extends \Google\Model
{
  
  public const ACTION_WORKLOAD_UPDATE_ACTION_UNSPECIFIED = 'WORKLOAD_UPDATE_ACTION_UNSPECIFIED';
  
  public const ACTION_APPLY = 'APPLY';
  
  public $action;
  
  public $createTime;
  
  public $updateName;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setUpdateName($updateName)
  {
    $this->updateName = $updateName;
  }
  
  public function getUpdateName()
  {
    return $this->updateName;
  }
}


class_alias(GoogleCloudAssuredworkloadsV1ApplyWorkloadUpdateOperationMetadata::class, 'Google_Service_Assuredworkloads_GoogleCloudAssuredworkloadsV1ApplyWorkloadUpdateOperationMetadata');
