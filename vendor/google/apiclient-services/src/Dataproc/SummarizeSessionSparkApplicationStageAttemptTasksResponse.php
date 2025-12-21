<?php


namespace Google\Service\Dataproc;

class SummarizeSessionSparkApplicationStageAttemptTasksResponse extends \Google\Model
{
  protected $stageAttemptTasksSummaryType = StageAttemptTasksSummary::class;
  protected $stageAttemptTasksSummaryDataType = '';

  
  public function setStageAttemptTasksSummary(StageAttemptTasksSummary $stageAttemptTasksSummary)
  {
    $this->stageAttemptTasksSummary = $stageAttemptTasksSummary;
  }
  
  public function getStageAttemptTasksSummary()
  {
    return $this->stageAttemptTasksSummary;
  }
}


class_alias(SummarizeSessionSparkApplicationStageAttemptTasksResponse::class, 'Google_Service_Dataproc_SummarizeSessionSparkApplicationStageAttemptTasksResponse');
