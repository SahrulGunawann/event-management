<?php


namespace Google\Service\Dataproc;

class AnalyzeOperationMetadata extends \Google\Collection
{
  
  public const ANALYZED_WORKLOAD_TYPE_WORKLOAD_TYPE_UNSPECIFIED = 'WORKLOAD_TYPE_UNSPECIFIED';
  
  public const ANALYZED_WORKLOAD_TYPE_BATCH = 'BATCH';
  protected $collection_key = 'warnings';
  
  public $analyzedWorkloadName;
  
  public $analyzedWorkloadType;
  
  public $analyzedWorkloadUuid;
  
  public $createTime;
  
  public $description;
  
  public $doneTime;
  
  public $labels;
  
  public $warnings;

  
  public function setAnalyzedWorkloadName($analyzedWorkloadName)
  {
    $this->analyzedWorkloadName = $analyzedWorkloadName;
  }
  
  public function getAnalyzedWorkloadName()
  {
    return $this->analyzedWorkloadName;
  }
  
  public function setAnalyzedWorkloadType($analyzedWorkloadType)
  {
    $this->analyzedWorkloadType = $analyzedWorkloadType;
  }
  
  public function getAnalyzedWorkloadType()
  {
    return $this->analyzedWorkloadType;
  }
  
  public function setAnalyzedWorkloadUuid($analyzedWorkloadUuid)
  {
    $this->analyzedWorkloadUuid = $analyzedWorkloadUuid;
  }
  
  public function getAnalyzedWorkloadUuid()
  {
    return $this->analyzedWorkloadUuid;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDoneTime($doneTime)
  {
    $this->doneTime = $doneTime;
  }
  
  public function getDoneTime()
  {
    return $this->doneTime;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setWarnings($warnings)
  {
    $this->warnings = $warnings;
  }
  
  public function getWarnings()
  {
    return $this->warnings;
  }
}


class_alias(AnalyzeOperationMetadata::class, 'Google_Service_Dataproc_AnalyzeOperationMetadata');
