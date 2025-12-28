<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3TextToSpeechSettings extends \Google\Model
{
  protected $synthesizeSpeechConfigsType = GoogleCloudDialogflowCxV3SynthesizeSpeechConfig::class;
  protected $synthesizeSpeechConfigsDataType = 'map';

  
  public function setSynthesizeSpeechConfigs($synthesizeSpeechConfigs)
  {
    $this->synthesizeSpeechConfigs = $synthesizeSpeechConfigs;
  }
  
  public function getSynthesizeSpeechConfigs()
  {
    return $this->synthesizeSpeechConfigs;
  }
}


class_alias(GoogleCloudDialogflowCxV3TextToSpeechSettings::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3TextToSpeechSettings');
