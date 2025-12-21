<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1EvaluationResult extends \Google\Collection
{
  protected $collection_key = 'candidateResults';
  protected $candidateResultsType = GoogleCloudAiplatformV1CandidateResult::class;
  protected $candidateResultsDataType = 'array';
  
  public $evaluationRequest;
  
  public $evaluationRun;
  
  public $metadata;
  
  public $metric;
  protected $requestType = GoogleCloudAiplatformV1EvaluationRequest::class;
  protected $requestDataType = '';

  
  public function setCandidateResults($candidateResults)
  {
    $this->candidateResults = $candidateResults;
  }
  
  public function getCandidateResults()
  {
    return $this->candidateResults;
  }
  
  public function setEvaluationRequest($evaluationRequest)
  {
    $this->evaluationRequest = $evaluationRequest;
  }
  
  public function getEvaluationRequest()
  {
    return $this->evaluationRequest;
  }
  
  public function setEvaluationRun($evaluationRun)
  {
    $this->evaluationRun = $evaluationRun;
  }
  
  public function getEvaluationRun()
  {
    return $this->evaluationRun;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setMetric($metric)
  {
    $this->metric = $metric;
  }
  
  public function getMetric()
  {
    return $this->metric;
  }
  
  public function setRequest(GoogleCloudAiplatformV1EvaluationRequest $request)
  {
    $this->request = $request;
  }
  
  public function getRequest()
  {
    return $this->request;
  }
}


class_alias(GoogleCloudAiplatformV1EvaluationResult::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1EvaluationResult');
