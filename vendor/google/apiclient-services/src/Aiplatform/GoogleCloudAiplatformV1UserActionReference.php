<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1UserActionReference extends \Google\Model
{
  
  public $dataLabelingJob;
  
  public $method;
  
  public $operation;

  
  public function setDataLabelingJob($dataLabelingJob)
  {
    $this->dataLabelingJob = $dataLabelingJob;
  }
  
  public function getDataLabelingJob()
  {
    return $this->dataLabelingJob;
  }
  
  public function setMethod($method)
  {
    $this->method = $method;
  }
  
  public function getMethod()
  {
    return $this->method;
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


class_alias(GoogleCloudAiplatformV1UserActionReference::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1UserActionReference');
