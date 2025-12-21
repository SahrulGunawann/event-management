<?php


namespace Google\Service\Assuredworkloads;

class GoogleCloudAssuredworkloadsV1MoveAnalysisGroup extends \Google\Model
{
  protected $analysisResultType = GoogleCloudAssuredworkloadsV1MoveAnalysisResult::class;
  protected $analysisResultDataType = '';
  
  public $displayName;
  protected $errorType = GoogleRpcStatus::class;
  protected $errorDataType = '';

  
  public function setAnalysisResult(GoogleCloudAssuredworkloadsV1MoveAnalysisResult $analysisResult)
  {
    $this->analysisResult = $analysisResult;
  }
  
  public function getAnalysisResult()
  {
    return $this->analysisResult;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setError(GoogleRpcStatus $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
}


class_alias(GoogleCloudAssuredworkloadsV1MoveAnalysisGroup::class, 'Google_Service_Assuredworkloads_GoogleCloudAssuredworkloadsV1MoveAnalysisGroup');
