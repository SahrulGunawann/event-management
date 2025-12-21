<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SuggestTrialsRequest extends \Google\Collection
{
  protected $collection_key = 'contexts';
  
  public $clientId;
  protected $contextsType = GoogleCloudAiplatformV1TrialContext::class;
  protected $contextsDataType = 'array';
  
  public $suggestionCount;

  
  public function setClientId($clientId)
  {
    $this->clientId = $clientId;
  }
  
  public function getClientId()
  {
    return $this->clientId;
  }
  
  public function setContexts($contexts)
  {
    $this->contexts = $contexts;
  }
  
  public function getContexts()
  {
    return $this->contexts;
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


class_alias(GoogleCloudAiplatformV1SuggestTrialsRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SuggestTrialsRequest');
