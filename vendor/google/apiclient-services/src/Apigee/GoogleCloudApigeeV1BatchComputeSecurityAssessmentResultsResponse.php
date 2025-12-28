<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1BatchComputeSecurityAssessmentResultsResponse extends \Google\Collection
{
  protected $collection_key = 'securityAssessmentResults';
  
  public $assessmentTime;
  
  public $nextPageToken;
  protected $securityAssessmentResultsType = GoogleCloudApigeeV1SecurityAssessmentResult::class;
  protected $securityAssessmentResultsDataType = 'array';

  
  public function setAssessmentTime($assessmentTime)
  {
    $this->assessmentTime = $assessmentTime;
  }
  
  public function getAssessmentTime()
  {
    return $this->assessmentTime;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSecurityAssessmentResults($securityAssessmentResults)
  {
    $this->securityAssessmentResults = $securityAssessmentResults;
  }
  
  public function getSecurityAssessmentResults()
  {
    return $this->securityAssessmentResults;
  }
}


class_alias(GoogleCloudApigeeV1BatchComputeSecurityAssessmentResultsResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1BatchComputeSecurityAssessmentResultsResponse');
