<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1SecurityAssessmentResult extends \Google\Model
{
  
  public $createTime;
  protected $errorType = GoogleRpcStatus::class;
  protected $errorDataType = '';
  protected $resourceType = GoogleCloudApigeeV1SecurityAssessmentResultResource::class;
  protected $resourceDataType = '';
  protected $scoringResultType = GoogleCloudApigeeV1SecurityAssessmentResultScoringResult::class;
  protected $scoringResultDataType = '';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setError(GoogleRpcStatus $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setResource(GoogleCloudApigeeV1SecurityAssessmentResultResource $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
  
  public function setScoringResult(GoogleCloudApigeeV1SecurityAssessmentResultScoringResult $scoringResult)
  {
    $this->scoringResult = $scoringResult;
  }
  
  public function getScoringResult()
  {
    return $this->scoringResult;
  }
}


class_alias(GoogleCloudApigeeV1SecurityAssessmentResult::class, 'Google_Service_Apigee_GoogleCloudApigeeV1SecurityAssessmentResult');
