<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3AgentGitIntegrationSettings extends \Google\Model
{
  protected $githubSettingsType = GoogleCloudDialogflowCxV3AgentGitIntegrationSettingsGithubSettings::class;
  protected $githubSettingsDataType = '';

  
  public function setGithubSettings(GoogleCloudDialogflowCxV3AgentGitIntegrationSettingsGithubSettings $githubSettings)
  {
    $this->githubSettings = $githubSettings;
  }
  
  public function getGithubSettings()
  {
    return $this->githubSettings;
  }
}


class_alias(GoogleCloudDialogflowCxV3AgentGitIntegrationSettings::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3AgentGitIntegrationSettings');
