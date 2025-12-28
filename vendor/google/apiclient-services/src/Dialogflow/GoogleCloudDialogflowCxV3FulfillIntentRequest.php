<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3FulfillIntentRequest extends \Google\Model
{
  protected $matchType = GoogleCloudDialogflowCxV3Match::class;
  protected $matchDataType = '';
  protected $matchIntentRequestType = GoogleCloudDialogflowCxV3MatchIntentRequest::class;
  protected $matchIntentRequestDataType = '';
  protected $outputAudioConfigType = GoogleCloudDialogflowCxV3OutputAudioConfig::class;
  protected $outputAudioConfigDataType = '';

  
  public function setMatch(GoogleCloudDialogflowCxV3Match $match)
  {
    $this->match = $match;
  }
  
  public function getMatch()
  {
    return $this->match;
  }
  
  public function setMatchIntentRequest(GoogleCloudDialogflowCxV3MatchIntentRequest $matchIntentRequest)
  {
    $this->matchIntentRequest = $matchIntentRequest;
  }
  
  public function getMatchIntentRequest()
  {
    return $this->matchIntentRequest;
  }
  
  public function setOutputAudioConfig(GoogleCloudDialogflowCxV3OutputAudioConfig $outputAudioConfig)
  {
    $this->outputAudioConfig = $outputAudioConfig;
  }
  
  public function getOutputAudioConfig()
  {
    return $this->outputAudioConfig;
  }
}


class_alias(GoogleCloudDialogflowCxV3FulfillIntentRequest::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3FulfillIntentRequest');
