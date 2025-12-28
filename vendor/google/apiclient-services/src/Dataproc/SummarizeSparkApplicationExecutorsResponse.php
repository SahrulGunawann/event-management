<?php


namespace Google\Service\Dataproc;

class SummarizeSparkApplicationExecutorsResponse extends \Google\Model
{
  protected $activeExecutorSummaryType = ConsolidatedExecutorSummary::class;
  protected $activeExecutorSummaryDataType = '';
  
  public $applicationId;
  protected $deadExecutorSummaryType = ConsolidatedExecutorSummary::class;
  protected $deadExecutorSummaryDataType = '';
  protected $totalExecutorSummaryType = ConsolidatedExecutorSummary::class;
  protected $totalExecutorSummaryDataType = '';

  
  public function setActiveExecutorSummary(ConsolidatedExecutorSummary $activeExecutorSummary)
  {
    $this->activeExecutorSummary = $activeExecutorSummary;
  }
  
  public function getActiveExecutorSummary()
  {
    return $this->activeExecutorSummary;
  }
  
  public function setApplicationId($applicationId)
  {
    $this->applicationId = $applicationId;
  }
  
  public function getApplicationId()
  {
    return $this->applicationId;
  }
  
  public function setDeadExecutorSummary(ConsolidatedExecutorSummary $deadExecutorSummary)
  {
    $this->deadExecutorSummary = $deadExecutorSummary;
  }
  
  public function getDeadExecutorSummary()
  {
    return $this->deadExecutorSummary;
  }
  
  public function setTotalExecutorSummary(ConsolidatedExecutorSummary $totalExecutorSummary)
  {
    $this->totalExecutorSummary = $totalExecutorSummary;
  }
  
  public function getTotalExecutorSummary()
  {
    return $this->totalExecutorSummary;
  }
}


class_alias(SummarizeSparkApplicationExecutorsResponse::class, 'Google_Service_Dataproc_SummarizeSparkApplicationExecutorsResponse');
