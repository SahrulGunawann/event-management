<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3DataStoreConnectionSignalsAnswerGenerationModelCallSignals extends \Google\Model
{
  
  public $model;
  
  public $modelOutput;
  
  public $renderedPrompt;

  
  public function setModel($model)
  {
    $this->model = $model;
  }
  
  public function getModel()
  {
    return $this->model;
  }
  
  public function setModelOutput($modelOutput)
  {
    $this->modelOutput = $modelOutput;
  }
  
  public function getModelOutput()
  {
    return $this->modelOutput;
  }
  
  public function setRenderedPrompt($renderedPrompt)
  {
    $this->renderedPrompt = $renderedPrompt;
  }
  
  public function getRenderedPrompt()
  {
    return $this->renderedPrompt;
  }
}


class_alias(GoogleCloudDialogflowCxV3DataStoreConnectionSignalsAnswerGenerationModelCallSignals::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3DataStoreConnectionSignalsAnswerGenerationModelCallSignals');
