<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3RestoreAgentRequest extends \Google\Model
{
  
  public const RESTORE_OPTION_RESTORE_OPTION_UNSPECIFIED = 'RESTORE_OPTION_UNSPECIFIED';
  
  public const RESTORE_OPTION_KEEP = 'KEEP';
  
  public const RESTORE_OPTION_FALLBACK = 'FALLBACK';
  
  public $agentContent;
  
  public $agentUri;
  protected $gitSourceType = GoogleCloudDialogflowCxV3RestoreAgentRequestGitSource::class;
  protected $gitSourceDataType = '';
  
  public $restoreOption;

  
  public function setAgentContent($agentContent)
  {
    $this->agentContent = $agentContent;
  }
  
  public function getAgentContent()
  {
    return $this->agentContent;
  }
  
  public function setAgentUri($agentUri)
  {
    $this->agentUri = $agentUri;
  }
  
  public function getAgentUri()
  {
    return $this->agentUri;
  }
  
  public function setGitSource(GoogleCloudDialogflowCxV3RestoreAgentRequestGitSource $gitSource)
  {
    $this->gitSource = $gitSource;
  }
  
  public function getGitSource()
  {
    return $this->gitSource;
  }
  
  public function setRestoreOption($restoreOption)
  {
    $this->restoreOption = $restoreOption;
  }
  
  public function getRestoreOption()
  {
    return $this->restoreOption;
  }
}


class_alias(GoogleCloudDialogflowCxV3RestoreAgentRequest::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3RestoreAgentRequest');
