<?php


namespace Google\Service\Bigquery;

class MultiClassClassificationMetrics extends \Google\Collection
{
  protected $collection_key = 'confusionMatrixList';
  protected $aggregateClassificationMetricsType = AggregateClassificationMetrics::class;
  protected $aggregateClassificationMetricsDataType = '';
  protected $confusionMatrixListType = ConfusionMatrix::class;
  protected $confusionMatrixListDataType = 'array';

  
  public function setAggregateClassificationMetrics(AggregateClassificationMetrics $aggregateClassificationMetrics)
  {
    $this->aggregateClassificationMetrics = $aggregateClassificationMetrics;
  }
  
  public function getAggregateClassificationMetrics()
  {
    return $this->aggregateClassificationMetrics;
  }
  
  public function setConfusionMatrixList($confusionMatrixList)
  {
    $this->confusionMatrixList = $confusionMatrixList;
  }
  
  public function getConfusionMatrixList()
  {
    return $this->confusionMatrixList;
  }
}


class_alias(MultiClassClassificationMetrics::class, 'Google_Service_Bigquery_MultiClassClassificationMetrics');
