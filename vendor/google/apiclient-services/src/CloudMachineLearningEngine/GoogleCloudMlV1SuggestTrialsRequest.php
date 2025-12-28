<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1SuggestTrialsRequest extends \Google\Model
{
  
  public $clientId;
  
  public $suggestionCount;

  
  public function setClientId($clientId)
  {
    $this->clientId = $clientId;
  }
  
  public function getClientId()
  {
    return $this->clientId;
  }
  
  public function setSuggestionCount($suggestionCount)
  {
    $this->suggestionCount = $suggestionCount;
  }
  
  public function getSuggestionCount()
  {
    return $this->suggestionCount;
  }
}


class_alias(GoogleCloudMlV1SuggestTrialsRequest::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1SuggestTrialsRequest');
