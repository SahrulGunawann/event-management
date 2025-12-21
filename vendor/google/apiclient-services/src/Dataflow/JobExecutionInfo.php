<?php


namespace Google\Service\Dataflow;

class JobExecutionInfo extends \Google\Model
{
  protected $stagesType = JobExecutionStageInfo::class;
  protected $stagesDataType = 'map';

  
  public function setStages($stages)
  {
    $this->stages = $stages;
  }
  
  public function getStages()
  {
    return $this->stages;
  }
}


class_alias(JobExecutionInfo::class, 'Google_Service_Dataflow_JobExecutionInfo');
