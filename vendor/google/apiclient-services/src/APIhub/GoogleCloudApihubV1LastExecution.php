<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1LastExecution extends \Google\Model
{
  
  public const RESULT_RESULT_UNSPECIFIED = 'RESULT_UNSPECIFIED';
  
  public const RESULT_SUCCEEDED = 'SUCCEEDED';
  
  public const RESULT_FAILED = 'FAILED';
  
  public $endTime;
  
  public $errorMessage;
  
  public $result;
  
  public $resultMetadata;
  
  public $startTime;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
  
  public function setResult($result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
  
  public function setResultMetadata($resultMetadata)
  {
    $this->resultMetadata = $resultMetadata;
  }
  
  public function getResultMetadata()
  {
    return $this->resultMetadata;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(GoogleCloudApihubV1LastExecution::class, 'Google_Service_APIhub_GoogleCloudApihubV1LastExecution');
