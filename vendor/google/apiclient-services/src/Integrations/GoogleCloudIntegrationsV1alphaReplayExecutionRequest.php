<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaReplayExecutionRequest extends \Google\Model
{
  
  public const REPLAY_MODE_REPLAY_MODE_UNSPECIFIED = 'REPLAY_MODE_UNSPECIFIED';
  
  public const REPLAY_MODE_REPLAY_MODE_FROM_BEGINNING = 'REPLAY_MODE_FROM_BEGINNING';
  
  public const REPLAY_MODE_REPLAY_MODE_POINT_OF_FAILURE = 'REPLAY_MODE_POINT_OF_FAILURE';
  protected $modifiedParametersType = GoogleCloudIntegrationsV1alphaValueType::class;
  protected $modifiedParametersDataType = 'map';
  
  public $replayMode;
  
  public $replayReason;
  
  public $updateMask;

  
  public function setModifiedParameters($modifiedParameters)
  {
    $this->modifiedParameters = $modifiedParameters;
  }
  
  public function getModifiedParameters()
  {
    return $this->modifiedParameters;
  }
  
  public function setReplayMode($replayMode)
  {
    $this->replayMode = $replayMode;
  }
  
  public function getReplayMode()
  {
    return $this->replayMode;
  }
  
  public function setReplayReason($replayReason)
  {
    $this->replayReason = $replayReason;
  }
  
  public function getReplayReason()
  {
    return $this->replayReason;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaReplayExecutionRequest::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaReplayExecutionRequest');
