<?php


namespace Google\Service\Dataform;

class ScheduledReleaseRecord extends \Google\Model
{
  
  public $compilationResult;
  protected $errorStatusType = Status::class;
  protected $errorStatusDataType = '';
  
  public $releaseTime;

  
  public function setCompilationResult($compilationResult)
  {
    $this->compilationResult = $compilationResult;
  }
  
  public function getCompilationResult()
  {
    return $this->compilationResult;
  }
  
  public function setErrorStatus(Status $errorStatus)
  {
    $this->errorStatus = $errorStatus;
  }
  
  public function getErrorStatus()
  {
    return $this->errorStatus;
  }
  
  public function setReleaseTime($releaseTime)
  {
    $this->releaseTime = $releaseTime;
  }
  
  public function getReleaseTime()
  {
    return $this->releaseTime;
  }
}


class_alias(ScheduledReleaseRecord::class, 'Google_Service_Dataform_ScheduledReleaseRecord');
