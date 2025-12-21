<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3LlmModelSettings extends \Google\Model
{
  
  public $model;
  
  public $promptText;

  
  public function setModel($model)
  {
    $this->model = $model;
  }
  
  public function getModel()
  {
    return $this->model;
  }
  
  public function setPromptText($promptText)
  {
    $this->promptText = $promptText;
  }
  
  public function getPromptText()
  {
    return $this->promptText;
  }
}


class_alias(GoogleCloudDialogflowCxV3LlmModelSettings::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3LlmModelSettings');
