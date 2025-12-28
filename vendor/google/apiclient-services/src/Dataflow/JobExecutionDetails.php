<?php


namespace Google\Service\Dataflow;

class JobExecutionDetails extends \Google\Collection
{
  protected $collection_key = 'stages';
  
  public $nextPageToken;
  protected $stagesType = StageSummary::class;
  protected $stagesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setStages($stages)
  {
    $this->stages = $stages;
  }
  
  public function getStages()
  {
    return $this->stages;
  }
}


class_alias(JobExecutionDetails::class, 'Google_Service_Dataflow_JobExecutionDetails');
