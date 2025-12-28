<?php


namespace Google\Service\TPU;

class Symptom extends \Google\Model
{
  
  public const SYMPTOM_TYPE_SYMPTOM_TYPE_UNSPECIFIED = 'SYMPTOM_TYPE_UNSPECIFIED';
  
  public const SYMPTOM_TYPE_LOW_MEMORY = 'LOW_MEMORY';
  
  public const SYMPTOM_TYPE_OUT_OF_MEMORY = 'OUT_OF_MEMORY';
  
  public const SYMPTOM_TYPE_EXECUTE_TIMED_OUT = 'EXECUTE_TIMED_OUT';
  
  public const SYMPTOM_TYPE_MESH_BUILD_FAIL = 'MESH_BUILD_FAIL';
  
  public const SYMPTOM_TYPE_HBM_OUT_OF_MEMORY = 'HBM_OUT_OF_MEMORY';
  
  public const SYMPTOM_TYPE_PROJECT_ABUSE = 'PROJECT_ABUSE';
  
  public $createTime;
  
  public $details;
  
  public $symptomType;
  
  public $workerId;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
  
  public function setSymptomType($symptomType)
  {
    $this->symptomType = $symptomType;
  }
  
  public function getSymptomType()
  {
    return $this->symptomType;
  }
  
  public function setWorkerId($workerId)
  {
    $this->workerId = $workerId;
  }
  
  public function getWorkerId()
  {
    return $this->workerId;
  }
}


class_alias(Symptom::class, 'Google_Service_TPU_Symptom');
