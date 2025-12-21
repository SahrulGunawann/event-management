<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1ListAssessmentsResponse extends \Google\Collection
{
  protected $collection_key = 'assessments';
  protected $assessmentsType = GoogleCloudContactcenterinsightsV1Assessment::class;
  protected $assessmentsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAssessments($assessments)
  {
    $this->assessments = $assessments;
  }
  
  public function getAssessments()
  {
    return $this->assessments;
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


class_alias(GoogleCloudContactcenterinsightsV1ListAssessmentsResponse::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1ListAssessmentsResponse');
