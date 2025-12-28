<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1SearchEvaluationsResponse extends \Google\Collection
{
  protected $collection_key = 'evaluations';
  protected $evaluationsType = GoogleCloudDatalabelingV1beta1Evaluation::class;
  protected $evaluationsDataType = 'array';
  
  public $nextPageToken;

  
  public function setEvaluations($evaluations)
  {
    $this->evaluations = $evaluations;
  }
  
  public function getEvaluations()
  {
    return $this->evaluations;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1SearchEvaluationsResponse::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1SearchEvaluationsResponse');
