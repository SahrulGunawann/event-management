<?php


namespace Google\Service\Dataproc;

class SummarizeSparkApplicationStagesResponse extends \Google\Model
{
  protected $stagesSummaryType = StagesSummary::class;
  protected $stagesSummaryDataType = '';

  
  public function setStagesSummary(StagesSummary $stagesSummary)
  {
    $this->stagesSummary = $stagesSummary;
  }
  
  public function getStagesSummary()
  {
    return $this->stagesSummary;
  }
}


class_alias(SummarizeSparkApplicationStagesResponse::class, 'Google_Service_Dataproc_SummarizeSparkApplicationStagesResponse');
