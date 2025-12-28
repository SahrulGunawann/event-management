<?php


namespace Google\Service\Dataproc;

class TaskResourceRequest extends \Google\Model
{
  public $amount;
  
  public $resourceName;

  public function setAmount($amount)
  {
    $this->amount = $amount;
  }
  public function getAmount()
  {
    return $this->amount;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
}


class_alias(TaskResourceRequest::class, 'Google_Service_Dataproc_TaskResourceRequest');
