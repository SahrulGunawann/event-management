<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3GenerativeSettingsFallbackSettings extends \Google\Collection
{
  protected $collection_key = 'promptTemplates';
  protected $promptTemplatesType = GoogleCloudDialogflowCxV3GenerativeSettingsFallbackSettingsPromptTemplate::class;
  protected $promptTemplatesDataType = 'array';
  
  public $selectedPrompt;

  
  public function setPromptTemplates($promptTemplates)
  {
    $this->promptTemplates = $promptTemplates;
  }
  
  public function getPromptTemplates()
  {
    return $this->promptTemplates;
  }
  
  public function setSelectedPrompt($selectedPrompt)
  {
    $this->selectedPrompt = $selectedPrompt;
  }
  
  public function getSelectedPrompt()
  {
    return $this->selectedPrompt;
  }
}


class_alias(GoogleCloudDialogflowCxV3GenerativeSettingsFallbackSettings::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3GenerativeSettingsFallbackSettings');
