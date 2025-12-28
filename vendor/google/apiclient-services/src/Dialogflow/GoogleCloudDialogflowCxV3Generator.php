<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3Generator extends \Google\Collection
{
  protected $collection_key = 'placeholders';
  
  public $displayName;
  protected $llmModelSettingsType = GoogleCloudDialogflowCxV3LlmModelSettings::class;
  protected $llmModelSettingsDataType = '';
  protected $modelParameterType = GoogleCloudDialogflowCxV3GeneratorModelParameter::class;
  protected $modelParameterDataType = '';
  
  public $name;
  protected $placeholdersType = GoogleCloudDialogflowCxV3GeneratorPlaceholder::class;
  protected $placeholdersDataType = 'array';
  protected $promptTextType = GoogleCloudDialogflowCxV3Phrase::class;
  protected $promptTextDataType = '';

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setLlmModelSettings(GoogleCloudDialogflowCxV3LlmModelSettings $llmModelSettings)
  {
    $this->llmModelSettings = $llmModelSettings;
  }
  
  public function getLlmModelSettings()
  {
    return $this->llmModelSettings;
  }
  
  public function setModelParameter(GoogleCloudDialogflowCxV3GeneratorModelParameter $modelParameter)
  {
    $this->modelParameter = $modelParameter;
  }
  
  public function getModelParameter()
  {
    return $this->modelParameter;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPlaceholders($placeholders)
  {
    $this->placeholders = $placeholders;
  }
  
  public function getPlaceholders()
  {
    return $this->placeholders;
  }
  
  public function setPromptText(GoogleCloudDialogflowCxV3Phrase $promptText)
  {
    $this->promptText = $promptText;
  }
  
  public function getPromptText()
  {
    return $this->promptText;
  }
}


class_alias(GoogleCloudDialogflowCxV3Generator::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3Generator');
