<?php


namespace Google\Service\Bigquery;

class DimensionalityReductionMetrics extends \Google\Model
{
  
  public $totalExplainedVarianceRatio;

  public function setTotalExplainedVarianceRatio($totalExplainedVarianceRatio)
  {
    $this->totalExplainedVarianceRatio = $totalExplainedVarianceRatio;
  }
  public function getTotalExplainedVarianceRatio()
  {
    return $this->totalExplainedVarianceRatio;
  }
}


class_alias(DimensionalityReductionMetrics::class, 'Google_Service_Bigquery_DimensionalityReductionMetrics');
