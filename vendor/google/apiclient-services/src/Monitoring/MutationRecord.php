<?php


namespace Google\Service\Monitoring;

class MutationRecord extends \Google\Model
{
  
  public $mutateTime;
  
  public $mutatedBy;

  
  public function setMutateTime($mutateTime)
  {
    $this->mutateTime = $mutateTime;
  }
  
  public function getMutateTime()
  {
    return $this->mutateTime;
  }
  
  public function setMutatedBy($mutatedBy)
  {
    $this->mutatedBy = $mutatedBy;
  }
  
  public function getMutatedBy()
  {
    return $this->mutatedBy;
  }
}


class_alias(MutationRecord::class, 'Google_Service_Monitoring_MutationRecord');
