<?php


namespace Google\Service\Batch;

class TaskGroupStatus extends \Google\Collection
{
  protected $collection_key = 'instances';
  
  public $counts;
  protected $instancesType = InstanceStatus::class;
  protected $instancesDataType = 'array';

  
  public function setCounts($counts)
  {
    $this->counts = $counts;
  }
  
  public function getCounts()
  {
    return $this->counts;
  }
  
  public function setInstances($instances)
  {
    $this->instances = $instances;
  }
  
  public function getInstances()
  {
    return $this->instances;
  }
}


class_alias(TaskGroupStatus::class, 'Google_Service_Batch_TaskGroupStatus');
