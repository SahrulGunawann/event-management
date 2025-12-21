<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3MatchIntentResponse extends \Google\Collection
{
  protected $collection_key = 'matches';
  protected $currentPageType = GoogleCloudDialogflowCxV3Page::class;
  protected $currentPageDataType = '';
  protected $matchesType = GoogleCloudDialogflowCxV3Match::class;
  protected $matchesDataType = 'array';
  
  public $text;
  
  public $transcript;
  
  public $triggerEvent;
  
  public $triggerIntent;

  
  public function setCurrentPage(GoogleCloudDialogflowCxV3Page $currentPage)
  {
    $this->currentPage = $currentPage;
  }
  
  public function getCurrentPage()
  {
    return $this->currentPage;
  }
  
  public function setMatches($matches)
  {
    $this->matches = $matches;
  }
  
  public function getMatches()
  {
    return $this->matches;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
  
  public function setTranscript($transcript)
  {
    $this->transcript = $transcript;
  }
  
  public function getTranscript()
  {
    return $this->transcript;
  }
  
  public function setTriggerEvent($triggerEvent)
  {
    $this->triggerEvent = $triggerEvent;
  }
  
  public function getTriggerEvent()
  {
    return $this->triggerEvent;
  }
  
  public function setTriggerIntent($triggerIntent)
  {
    $this->triggerIntent = $triggerIntent;
  }
  
  public function getTriggerIntent()
  {
    return $this->triggerIntent;
  }
}


class_alias(GoogleCloudDialogflowCxV3MatchIntentResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3MatchIntentResponse');
