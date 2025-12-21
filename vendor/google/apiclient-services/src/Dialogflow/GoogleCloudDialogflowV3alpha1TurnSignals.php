<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV3alpha1TurnSignals extends \Google\Collection
{
  protected $collection_key = 'webhookStatuses';
  
  public $agentEscalated;
  
  public $dtmfUsed;
  
  public $failureReasons;
  
  public $noMatch;
  
  public $noUserInput;
  
  public $reachedEndPage;
  
  public $sentimentMagnitude;
  
  public $sentimentScore;
  
  public $triggeredAbandonmentEvent;
  
  public $userEscalated;
  
  public $webhookStatuses;

  
  public function setAgentEscalated($agentEscalated)
  {
    $this->agentEscalated = $agentEscalated;
  }
  
  public function getAgentEscalated()
  {
    return $this->agentEscalated;
  }
  
  public function setDtmfUsed($dtmfUsed)
  {
    $this->dtmfUsed = $dtmfUsed;
  }
  
  public function getDtmfUsed()
  {
    return $this->dtmfUsed;
  }
  
  public function setFailureReasons($failureReasons)
  {
    $this->failureReasons = $failureReasons;
  }
  
  public function getFailureReasons()
  {
    return $this->failureReasons;
  }
  
  public function setNoMatch($noMatch)
  {
    $this->noMatch = $noMatch;
  }
  
  public function getNoMatch()
  {
    return $this->noMatch;
  }
  
  public function setNoUserInput($noUserInput)
  {
    $this->noUserInput = $noUserInput;
  }
  
  public function getNoUserInput()
  {
    return $this->noUserInput;
  }
  
  public function setReachedEndPage($reachedEndPage)
  {
    $this->reachedEndPage = $reachedEndPage;
  }
  
  public function getReachedEndPage()
  {
    return $this->reachedEndPage;
  }
  
  public function setSentimentMagnitude($sentimentMagnitude)
  {
    $this->sentimentMagnitude = $sentimentMagnitude;
  }
  
  public function getSentimentMagnitude()
  {
    return $this->sentimentMagnitude;
  }
  
  public function setSentimentScore($sentimentScore)
  {
    $this->sentimentScore = $sentimentScore;
  }
  
  public function getSentimentScore()
  {
    return $this->sentimentScore;
  }
  
  public function setTriggeredAbandonmentEvent($triggeredAbandonmentEvent)
  {
    $this->triggeredAbandonmentEvent = $triggeredAbandonmentEvent;
  }
  
  public function getTriggeredAbandonmentEvent()
  {
    return $this->triggeredAbandonmentEvent;
  }
  
  public function setUserEscalated($userEscalated)
  {
    $this->userEscalated = $userEscalated;
  }
  
  public function getUserEscalated()
  {
    return $this->userEscalated;
  }
  
  public function setWebhookStatuses($webhookStatuses)
  {
    $this->webhookStatuses = $webhookStatuses;
  }
  
  public function getWebhookStatuses()
  {
    return $this->webhookStatuses;
  }
}


class_alias(GoogleCloudDialogflowV3alpha1TurnSignals::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV3alpha1TurnSignals');
