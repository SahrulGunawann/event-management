<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RollbackMemoryRequest extends \Google\Model
{
  
  public $targetRevisionId;

  
  public function setTargetRevisionId($targetRevisionId)
  {
    $this->targetRevisionId = $targetRevisionId;
  }
  
  public function getTargetRevisionId()
  {
    return $this->targetRevisionId;
  }
}


class_alias(GoogleCloudAiplatformV1RollbackMemoryRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RollbackMemoryRequest');
