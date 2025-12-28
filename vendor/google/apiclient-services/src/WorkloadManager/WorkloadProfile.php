<?php


namespace Google\Service\WorkloadManager;

class WorkloadProfile extends \Google\Model
{
  
  public const WORKLOAD_TYPE_WORKLOAD_TYPE_UNSPECIFIED = 'WORKLOAD_TYPE_UNSPECIFIED';
  
  public const WORKLOAD_TYPE_S4_HANA = 'S4_HANA';
  
  public $labels;
  
  public $name;
  
  public $refreshedTime;
  protected $sapWorkloadType = SapWorkload::class;
  protected $sapWorkloadDataType = '';
  
  public $workloadType;

  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRefreshedTime($refreshedTime)
  {
    $this->refreshedTime = $refreshedTime;
  }
  
  public function getRefreshedTime()
  {
    return $this->refreshedTime;
  }
  
  public function setSapWorkload(SapWorkload $sapWorkload)
  {
    $this->sapWorkload = $sapWorkload;
  }
  
  public function getSapWorkload()
  {
    return $this->sapWorkload;
  }
  
  public function setWorkloadType($workloadType)
  {
    $this->workloadType = $workloadType;
  }
  
  public function getWorkloadType()
  {
    return $this->workloadType;
  }
}


class_alias(WorkloadProfile::class, 'Google_Service_WorkloadManager_WorkloadProfile');
