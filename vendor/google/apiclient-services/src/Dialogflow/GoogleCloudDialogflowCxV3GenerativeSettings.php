<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3GenerativeSettings extends \Google\Model
{
  protected $fallbackSettingsType = GoogleCloudDialogflowCxV3GenerativeSettingsFallbackSettings::class;
  protected $fallbackSettingsDataType = '';
  protected $generativeSafetySettingsType = GoogleCloudDialogflowCxV3SafetySettings::class;
  protected $generativeSafetySettingsDataType = '';
  protected $knowledgeConnectorSettingsType = GoogleCloudDialogflowCxV3GenerativeSettingsKnowledgeConnectorSettings::class;
  protected $knowledgeConnectorSettingsDataType = '';
  
  public $languageCode;
  protected $llmModelSettingsType = GoogleCloudDialogflowCxV3LlmModelSettings::class;
  protected $llmModelSettingsDataType = '';
  
  public $name;

  
  public function setFallbackSettings(GoogleCloudDialogflowCxV3GenerativeSettingsFallbackSettings $fallbackSettings)
  {
    $this->fallbackSettings = $fallbackSettings;
  }
  
  public function getFallbackSettings()
  {
    return $this->fallbackSettings;
  }
  
  public function setGenerativeSafetySettings(GoogleCloudDialogflowCxV3SafetySettings $generativeSafetySettings)
  {
    $this->generativeSafetySettings = $generativeSafetySettings;
  }
  
  public function getGenerativeSafetySettings()
  {
    return $this->generativeSafetySettings;
  }
  
  public function setKnowledgeConnectorSettings(GoogleCloudDialogflowCxV3GenerativeSettingsKnowledgeConnectorSettings $knowledgeConnectorSettings)
  {
    $this->knowledgeConnectorSettings = $knowledgeConnectorSettings;
  }
  
  public function getKnowledgeConnectorSettings()
  {
    return $this->knowledgeConnectorSettings;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setLlmModelSettings(GoogleCloudDialogflowCxV3LlmModelSettings $llmModelSettings)
  {
    $this->llmModelSettings = $llmModelSettings;
  }
  
  public function getLlmModelSettings()
  {
    return $this->llmModelSettings;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudDialogflowCxV3GenerativeSettings::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3GenerativeSettings');
