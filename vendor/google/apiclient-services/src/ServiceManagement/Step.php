<?php


namespace Google\Service\ServiceManagement;

class Step extends \Google\Model
{
  
  public const STATUS_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  
  public const STATUS_DONE = 'DONE';
  
  public const STATUS_NOT_STARTED = 'NOT_STARTED';
  
  public const STATUS_IN_PROGRESS = 'IN_PROGRESS';
  
  public const STATUS_FAILED = 'FAILED';
  
  public const STATUS_CANCELLED = 'CANCELLED';
  
  public $description;
  
  public $status;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(Step::class, 'Google_Service_ServiceManagement_Step');
