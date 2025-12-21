<?php


namespace Google\Service\OSConfig;

class GoogleCloudOsconfigV2PolicyOrchestratorOrchestrationState extends \Google\Model
{
  protected $currentIterationStateType = GoogleCloudOsconfigV2PolicyOrchestratorIterationState::class;
  protected $currentIterationStateDataType = '';
  protected $previousIterationStateType = GoogleCloudOsconfigV2PolicyOrchestratorIterationState::class;
  protected $previousIterationStateDataType = '';

  
  public function setCurrentIterationState(GoogleCloudOsconfigV2PolicyOrchestratorIterationState $currentIterationState)
  {
    $this->currentIterationState = $currentIterationState;
  }
  
  public function getCurrentIterationState()
  {
    return $this->currentIterationState;
  }
  
  public function setPreviousIterationState(GoogleCloudOsconfigV2PolicyOrchestratorIterationState $previousIterationState)
  {
    $this->previousIterationState = $previousIterationState;
  }
  
  public function getPreviousIterationState()
  {
    return $this->previousIterationState;
  }
}


class_alias(GoogleCloudOsconfigV2PolicyOrchestratorOrchestrationState::class, 'Google_Service_OSConfig_GoogleCloudOsconfigV2PolicyOrchestratorOrchestrationState');
