<?php


namespace Google\Service\Dataflow;

class StreamingComputationTask extends \Google\Collection
{
  
  public const TASK_TYPE_STREAMING_COMPUTATION_TASK_UNKNOWN = 'STREAMING_COMPUTATION_TASK_UNKNOWN';
  
  public const TASK_TYPE_STREAMING_COMPUTATION_TASK_STOP = 'STREAMING_COMPUTATION_TASK_STOP';
  
  public const TASK_TYPE_STREAMING_COMPUTATION_TASK_START = 'STREAMING_COMPUTATION_TASK_START';
  protected $collection_key = 'dataDisks';
  protected $computationRangesType = StreamingComputationRanges::class;
  protected $computationRangesDataType = 'array';
  protected $dataDisksType = MountedDataDisk::class;
  protected $dataDisksDataType = 'array';
  
  public $taskType;

  
  public function setComputationRanges($computationRanges)
  {
    $this->computationRanges = $computationRanges;
  }
  
  public function getComputationRanges()
  {
    return $this->computationRanges;
  }
  
  public function setDataDisks($dataDisks)
  {
    $this->dataDisks = $dataDisks;
  }
  
  public function getDataDisks()
  {
    return $this->dataDisks;
  }
  
  public function setTaskType($taskType)
  {
    $this->taskType = $taskType;
  }
  
  public function getTaskType()
  {
    return $this->taskType;
  }
}


class_alias(StreamingComputationTask::class, 'Google_Service_Dataflow_StreamingComputationTask');
