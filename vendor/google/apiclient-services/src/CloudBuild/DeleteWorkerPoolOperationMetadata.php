<?php


namespace Google\Service\CloudBuild;

class DeleteWorkerPoolOperationMetadata extends \Google\Model
{
  
  public $completeTime;
  
  public $createTime;
  
  public $workerPool;

  
  public function setCompleteTime($completeTime)
  {
    $this->completeTime = $completeTime;
  }
  
  public function getCompleteTime()
  {
    return $this->completeTime;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setWorkerPool($workerPool)
  {
    $this->workerPool = $workerPool;
  }
  
  public function getWorkerPool()
  {
    return $this->workerPool;
  }
}


class_alias(DeleteWorkerPoolOperationMetadata::class, 'Google_Service_CloudBuild_DeleteWorkerPoolOperationMetadata');
