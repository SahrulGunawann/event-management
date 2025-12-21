<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta3EvaluationReference extends \Google\Model
{
  protected $aggregateMetricsType = GoogleCloudDocumentaiV1beta3EvaluationMetrics::class;
  protected $aggregateMetricsDataType = '';
  protected $aggregateMetricsExactType = GoogleCloudDocumentaiV1beta3EvaluationMetrics::class;
  protected $aggregateMetricsExactDataType = '';
  
  public $evaluation;
  
  public $operation;

  
  public function setAggregateMetrics(GoogleCloudDocumentaiV1beta3EvaluationMetrics $aggregateMetrics)
  {
    $this->aggregateMetrics = $aggregateMetrics;
  }
  
  public function getAggregateMetrics()
  {
    return $this->aggregateMetrics;
  }
  
  public function setAggregateMetricsExact(GoogleCloudDocumentaiV1beta3EvaluationMetrics $aggregateMetricsExact)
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


class_alias(GoogleCloudDocumentaiV1beta3EvaluationReference::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta3EvaluationReference');
