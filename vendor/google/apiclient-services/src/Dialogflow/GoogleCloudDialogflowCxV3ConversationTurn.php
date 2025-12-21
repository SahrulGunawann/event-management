<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ConversationTurn extends \Google\Model
{
  protected $userInputType = GoogleCloudDialogflowCxV3ConversationTurnUserInput::class;
  protected $userInputDataType = '';
  protected $virtualAgentOutputType = GoogleCloudDialogflowCxV3ConversationTurnVirtualAgentOutput::class;
  protected $virtualAgentOutputDataType = '';

  
  public function setUserInput(GoogleCloudDialogflowCxV3ConversationTurnUserInput $userInput)
  {
    $this->userInput = $userInput;
  }
  
  public function getUserInput()
  {
    return $this->userInput;
  }
  
  public function setVirtualAgentOutput(GoogleCloudDialogflowCxV3ConversationTurnVirtualAgentOutput $virtualAgentOutput)
  {
    $this->virtualAgentOutput = $virtualAgentOutput;
  }
  
  public function getVirtualAgentOutput()
  {
    return $this->virtualAgentOutput;
  }
}


class_alias(GoogleCloudDialogflowCxV3ConversationTurn::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ConversationTurn');
