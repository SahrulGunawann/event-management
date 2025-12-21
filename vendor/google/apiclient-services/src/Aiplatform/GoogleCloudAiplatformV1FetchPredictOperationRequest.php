<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FetchPredictOperationRequest extends \Google\Model
{
  
  public $operationName;

  
  public function setOperationName($operationName)
  {
    $this->operationName = $operationName;
  }
  
  public function getOperationName()
  {
    return $this->operationName;
  }
}


class_alias(GoogleCloudAiplatformV1FetchPredictOperationRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FetchPredictOperationRequest');
