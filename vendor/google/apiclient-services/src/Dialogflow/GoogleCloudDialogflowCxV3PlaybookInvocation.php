<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3PlaybookInvocation extends \Google\Model
{
  
  public const PLAYBOOK_STATE_OUTPUT_STATE_UNSPECIFIED = 'OUTPUT_STATE_UNSPECIFIED';
  
  public const PLAYBOOK_STATE_OUTPUT_STATE_OK = 'OUTPUT_STATE_OK';
  
  public const PLAYBOOK_STATE_OUTPUT_STATE_CANCELLED = 'OUTPUT_STATE_CANCELLED';
  
  public const PLAYBOOK_STATE_OUTPUT_STATE_FAILED = 'OUTPUT_STATE_FAILED';
  
  public const PLAYBOOK_STATE_OUTPUT_STATE_ESCALATED = 'OUTPUT_STATE_ESCALATED';
  
  public const PLAYBOOK_STATE_OUTPUT_STATE_PENDING = 'OUTPUT_STATE_PENDING';
  
  public $displayName;
  
  public $playbook;
  protected $playbookInputType = GoogleCloudDialogflowCxV3PlaybookInput::class;
  protected $playbookInputDataType = '';
  protected $playbookOutputType = GoogleCloudDialogflowCxV3PlaybookOutput::class;
  protected $playbookOutputDataType = '';
  
  public $playbookState;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setPlaybook($playbook)
  {
    $this->playbook = $playbook;
  }
  
  public function getPlaybook()
  {
    return $this->playbook;
  }
  
  public function setPlaybookInput(GoogleCloudDialogflowCxV3PlaybookInput $playbookInput)
  {
    $this->playbookInput = $playbookInput;
  }
  
  public function getPlaybookInput()
  {
    return $this->playbookInput;
  }
  
  public function setPlaybookOutput(GoogleCloudDialogflowCxV3PlaybookOutput $playbookOutput)
  {
    $this->playbookOutput = $playbookOutput;
  }
  
  public function getPlaybookOutput()
  {
    return $this->playbookOutput;
  }
  
  public function setPlaybookState($playbookState)
  {
    $this->playbookState = $playbookState;
  }
  
  public function getPlaybookState()
  {
    return $this->playbookState;
  }
}


class_alias(GoogleCloudDialogflowCxV3PlaybookInvocation::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3PlaybookInvocation');
