<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RubricBasedInstructionFollowingInstance extends \Google\Model
{
  
  public $jsonInstance;

  
  public function setJsonInstance($jsonInstance)
  {
    $this->jsonInstance = $jsonInstance;
  }
  
  public function getJsonInstance()
  {
    return $this->jsonInstance;
  }
}


class_alias(GoogleCloudAiplatformV1RubricBasedInstructionFollowingInstance::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RubricBasedInstructionFollowingInstance');
