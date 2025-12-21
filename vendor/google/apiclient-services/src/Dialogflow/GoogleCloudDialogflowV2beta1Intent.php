<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1Intent extends \Google\Collection
{
  
  public const WEBHOOK_STATE_WEBHOOK_STATE_UNSPECIFIED = 'WEBHOOK_STATE_UNSPECIFIED';
  
  public const WEBHOOK_STATE_WEBHOOK_STATE_ENABLED = 'WEBHOOK_STATE_ENABLED';
  
  public const WEBHOOK_STATE_WEBHOOK_STATE_ENABLED_FOR_SLOT_FILLING = 'WEBHOOK_STATE_ENABLED_FOR_SLOT_FILLING';
  protected $collection_key = 'trainingPhrases';
  
  public $action;
  
  public $defaultResponsePlatforms;
  
  public $displayName;
  
  public $endInteraction;
  
  public $events;
  protected $followupIntentInfoType = GoogleCloudDialogflowV2beta1IntentFollowupIntentInfo::class;
  protected $followupIntentInfoDataType = 'array';
  
  public $inputContextNames;
  
  public $isFallback;
  
  public $liveAgentHandoff;
  protected $messagesType = GoogleCloudDialogflowV2beta1IntentMessage::class;
  protected $messagesDataType = 'array';
  
  public $mlDisabled;
  
  public $mlEnabled;
  
  public $name;
  protected $outputContextsType = GoogleCloudDialogflowV2beta1Context::class;
  protected $outputContextsDataType = 'array';
  protected $parametersType = GoogleCloudDialogflowV2beta1IntentParameter::class;
  protected $parametersDataType = 'array';
  
  public $parentFollowupIntentName;
  
  public $priority;
  
  public $resetContexts;
  
  public $rootFollowupIntentName;
  protected $trainingPhrasesType = GoogleCloudDialogflowV2beta1IntentTrainingPhrase::class;
  protected $trainingPhrasesDataType = 'array';
  
  public $webhookState;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setDefaultResponsePlatforms($defaultResponsePlatforms)
  {
    $this->defaultResponsePlatforms = $defaultResponsePlatforms;
  }
  
  public function getDefaultResponsePlatforms()
  {
    return $this->defaultResponsePlatforms;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEndInteraction($endInteraction)
  {
    $this->endInteraction = $endInteraction;
  }
  
  public function getEndInteraction()
  {
    return $this->endInteraction;
  }
  
  public function setEvents($events)
  {
    $this->events = $events;
  }
  
  public function getEvents()
  {
    return $this->events;
  }
  
  public function setFollowupIntentInfo($followupIntentInfo)
  {
    $this->followupIntentInfo = $followupIntentInfo;
  }
  
  public function getFollowupIntentInfo()
  {
    return $this->followupIntentInfo;
  }
  
  public function setInputContextNames($inputContextNames)
  {
    $this->inputContextNames = $inputContextNames;
  }
  
  public function getInputContextNames()
  {
    return $this->inputContextNames;
  }
  
  public function setIsFallback($isFallback)
  {
    $this->isFallback = $isFallback;
  }
  
  public function getIsFallback()
  {
    return $this->isFallback;
  }
  
  public function setLiveAgentHandoff($liveAgentHandoff)
  {
    $this->liveAgentHandoff = $liveAgentHandoff;
  }
  
  public function getLiveAgentHandoff()
  {
    return $this->liveAgentHandoff;
  }
  
  public function setMessages($messages)
  {
    $this->messages = $messages;
  }
  
  public function getMessages()
  {
    return $this->messages;
  }
  
  public function setMlDisabled($mlDisabled)
  {
    $this->mlDisabled = $mlDisabled;
  }
  
  public function getMlDisabled()
  {
    return $this->mlDisabled;
  }
  
  public function setMlEnabled($mlEnabled)
  {
    $this->mlEnabled = $mlEnabled;
  }
  
  public function getMlEnabled()
  {
    return $this->mlEnabled;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOutputContexts($outputContexts)
  {
    $this->outputContexts = $outputContexts;
  }
  
  public function getOutputContexts()
  {
    return $this->outputContexts;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
  
  public function setParentFollowupIntentName($parentFollowupIntentName)
  {
    $this->parentFollowupIntentName = $parentFollowupIntentName;
  }
  
  public function getParentFollowupIntentName()
  {
    return $this->parentFollowupIntentName;
  }
  
  public function setPriority($priority)
  {
    $this->priority = $priority;
  }
  
  public function getPriority()
  {
    return $this->priority;
  }
  
  public function setResetContexts($resetContexts)
  {
    $this->resetContexts = $resetContexts;
  }
  
  public function getResetContexts()
  {
    return $this->resetContexts;
  }
  
  public function setRootFollowupIntentName($rootFollowupIntentName)
  {
    $this->rootFollowupIntentName = $rootFollowupIntentName;
  }
  
  public function getRootFollowupIntentName()
  {
    return $this->rootFollowupIntentName;
  }
  
  public function setTrainingPhrases($trainingPhrases)
  {
    $this->trainingPhrases = $trainingPhrases;
  }
  
  public function getTrainingPhrases()
  {
    return $this->trainingPhrases;
  }
  
  public function setWebhookState($webhookState)
  {
    $this->webhookState = $webhookState;
  }
  
  public function getWebhookState()
  {
    return $this->webhookState;
  }
}


class_alias(GoogleCloudDialogflowV2beta1Intent::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1Intent');
