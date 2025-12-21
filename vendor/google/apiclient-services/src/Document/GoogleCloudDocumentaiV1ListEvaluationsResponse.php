<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1ListEvaluationsResponse extends \Google\Collection
{
  protected $collection_key = 'evaluations';
  protected $evaluationsType = GoogleCloudDocumentaiV1Evaluation::class;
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


class_alias(GoogleCloudDocumentaiV1ListEvaluationsResponse::class, 'Google_Service_Document_GoogleCloudDocumentaiV1ListEvaluationsResponse');
