<?php


namespace Google\Service\Dataflow;

class JobExecutionStageInfo extends \Google\Collection
{
  protected $collection_key = 'stepName';
  
  public $stepName;

  
  public function setStepName($stepName)
  {
    $this->stepName = $stepName;
  }
  
  public function getStepName()
  {
    return $this->stepName;
  }
}


class_alias(JobExecutionStageInfo::class, 'Google_Service_Dataflow_JobExecutionStageInfo');
