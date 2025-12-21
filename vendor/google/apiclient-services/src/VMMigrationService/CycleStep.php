<?php


namespace Google\Service\VMMigrationService;

class CycleStep extends \Google\Model
{
  
  public $endTime;
  protected $initializingReplicationType = InitializingReplicationStep::class;
  protected $initializingReplicationDataType = '';
  protected $postProcessingType = PostProcessingStep::class;
  protected $postProcessingDataType = '';
  protected $replicatingType = ReplicatingStep::class;
  protected $replicatingDataType = '';
  
  public $startTime;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setInitializingReplication(InitializingReplicationStep $initializingReplication)
  {
    $this->initializingReplication = $initializingReplication;
  }
  
  public function getInitializingReplication()
  {
    return $this->initializingReplication;
  }
  
  public function setPostProcessing(PostProcessingStep $postProcessing)
  {
    $this->postProcessing = $postProcessing;
  }
  
  public function getPostProcessing()
  {
    return $this->postProcessing;
  }
  
  public function setReplicating(ReplicatingStep $replicating)
  {
    $this->replicating = $replicating;
  }
  
  public function getReplicating()
  {
    return $this->replicating;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(CycleStep::class, 'Google_Service_VMMigrationService_CycleStep');
