<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3QueryInput extends \Google\Model
{
  protected $audioType = GoogleCloudDialogflowCxV3AudioInput::class;
  protected $audioDataType = '';
  protected $dtmfType = GoogleCloudDialogflowCxV3DtmfInput::class;
  protected $dtmfDataType = '';
  protected $eventType = GoogleCloudDialogflowCxV3EventInput::class;
  protected $eventDataType = '';
  protected $intentType = GoogleCloudDialogflowCxV3IntentInput::class;
  protected $intentDataType = '';
  
  public $languageCode;
  protected $textType = GoogleCloudDialogflowCxV3TextInput::class;
  protected $textDataType = '';
  protected $toolCallResultType = GoogleCloudDialogflowCxV3ToolCallResult::class;
  protected $toolCallResultDataType = '';

  
  public function setAudio(GoogleCloudDialogflowCxV3AudioInput $audio)
  {
    $this->audio = $audio;
  }
  
  public function getAudio()
  {
    return $this->audio;
  }
  
  public function setDtmf(GoogleCloudDialogflowCxV3DtmfInput $dtmf)
  {
    $this->dtmf = $dtmf;
  }
  
  public function getDtmf()
  {
    return $this->dtmf;
  }
  
  public function setEvent(GoogleCloudDialogflowCxV3EventInput $event)
  {
    $this->event = $event;
  }
  
  public function getEvent()
  {
    return $this->event;
  }
  
  public function setIntent(GoogleCloudDialogflowCxV3IntentInput $intent)
  {
    $this->intent = $intent;
  }
  
  public function getIntent()
  {
    return $this->intent;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setText(GoogleCloudDialogflowCxV3TextInput $text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
  
  public function setToolCallResult(GoogleCloudDialogflowCxV3ToolCallResult $toolCallResult)
  {
    $this->toolCallResult = $toolCallResult;
  }
  
  public function getToolCallResult()
  {
    return $this->toolCallResult;
  }
}


class_alias(GoogleCloudDialogflowCxV3QueryInput::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3QueryInput');
