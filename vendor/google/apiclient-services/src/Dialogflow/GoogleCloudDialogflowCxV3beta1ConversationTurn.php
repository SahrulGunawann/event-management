<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1ConversationTurn extends \Google\Model
{
  protected $userInputType = GoogleCloudDialogflowCxV3beta1ConversationTurnUserInput::class;
  protected $userInputDataType = '';
  protected $virtualAgentOutputType = GoogleCloudDialogflowCxV3beta1ConversationTurnVirtualAgentOutput::class;
  protected $virtualAgentOutputDataType = '';

  
  public function setUserInput(GoogleCloudDialogflowCxV3beta1ConversationTurnUserInput $userInput)
  {
    $this->userInput = $userInput;
  }
  
  public function getUserInput()
  {
    return $this->userInput;
  }
  
  public function setVirtualAgentOutput(GoogleCloudDialogflowCxV3beta1ConversationTurnVirtualAgentOutput $virtualAgentOutput)
  {
    $this->virtualAgentOutput = $virtualAgentOutput;
  }
  
  public function getVirtualAgentOutput()
  {
    return $this->virtualAgentOutput;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1ConversationTurn::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1ConversationTurn');
