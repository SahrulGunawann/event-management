<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2SubmitBuildResponse extends \Google\Model
{
  
  public $baseImageUri;
  
  public $baseImageWarning;
  protected $buildOperationType = GoogleLongrunningOperation::class;
  protected $buildOperationDataType = '';

  
  public function setBaseImageUri($baseImageUri)
  {
    $this->baseImageUri = $baseImageUri;
  }
  
  public function getBaseImageUri()
  {
    return $this->baseImageUri;
  }
  
  public function setBaseImageWarning($baseImageWarning)
  {
    $this->baseImageWarning = $baseImageWarning;
  }
  
  public function getBaseImageWarning()
  {
    return $this->baseImageWarning;
  }
  
  public function setBuildOperation(GoogleLongrunningOperation $buildOperation)
  {
    $this->buildOperation = $buildOperation;
  }
  
  public function getBuildOperation()
  {
    return $this->buildOperation;
  }
}


class_alias(GoogleCloudRunV2SubmitBuildResponse::class, 'Google_Service_CloudRun_GoogleCloudRunV2SubmitBuildResponse');
