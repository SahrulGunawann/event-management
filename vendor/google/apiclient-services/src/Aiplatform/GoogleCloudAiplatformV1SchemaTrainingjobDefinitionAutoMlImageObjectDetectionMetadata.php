<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutoMlImageObjectDetectionMetadata extends \Google\Model
{
  
  public const SUCCESSFUL_STOP_REASON_SUCCESSFUL_STOP_REASON_UNSPECIFIED = 'SUCCESSFUL_STOP_REASON_UNSPECIFIED';
  
  public const SUCCESSFUL_STOP_REASON_BUDGET_REACHED = 'BUDGET_REACHED';
  
  public const SUCCESSFUL_STOP_REASON_MODEL_CONVERGED = 'MODEL_CONVERGED';
  
  public $costMilliNodeHours;
  
  public $successfulStopReason;

  
  public function setCostMilliNodeHours($costMilliNodeHours)
  {
    $this->costMilliNodeHours = $costMilliNodeHours;
  }
  
  public function getCostMilliNodeHours()
  {
    return $this->costMilliNodeHours;
  }
  
  public function setSuccessfulStopReason($successfulStopReason)
  {
    $this->successfulStopReason = $successfulStopReason;
  }
  
  public function getSuccessfulStopReason()
  {
    return $this->successfulStopReason;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutoMlImageObjectDetectionMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutoMlImageObjectDetectionMetadata');
