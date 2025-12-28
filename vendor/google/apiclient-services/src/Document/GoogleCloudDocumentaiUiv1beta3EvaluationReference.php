<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3EvaluationReference extends \Google\Model
{
  protected $aggregateMetricsType = GoogleCloudDocumentaiUiv1beta3EvaluationMetrics::class;
  protected $aggregateMetricsDataType = '';
  protected $aggregateMetricsExactType = GoogleCloudDocumentaiUiv1beta3EvaluationMetrics::class;
  protected $aggregateMetricsExactDataType = '';
  
  public $evaluation;
  
  public $operation;

  
  public function setAggregateMetrics(GoogleCloudDocumentaiUiv1beta3EvaluationMetrics $aggregateMetrics)
  {
    $this->aggregateMetrics = $aggregateMetrics;
  }
  
  public function getAggregateMetrics()
  {
    return $this->aggregateMetrics;
  }
  
  public function setAggregateMetricsExact(GoogleCloudDocumentaiUiv1beta3EvaluationMetrics $aggregateMetricsExact)
  {
    $this->aggregateMetricsExact = $aggregateMetricsExact;
  }
  
  public function getAggregateMetricsExact()
  {
    return $this->aggregateMetricsExact;
  }
  
  public function setEvaluation($evaluation)
  {
    $this->evaluation = $evaluation;
  }
  
  public function getEvaluation()
  {
    return $this->evaluation;
  }
  
  public function setOperation($operation)
  {
    $this->operation = $operation;
  }
  
  public function getOperation()
  {
    return $this->operation;
  }
}


class_alias(GoogleCloudDocumentaiUiv1beta3EvaluationReference::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3EvaluationReference');
