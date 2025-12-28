<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1ImportIntentsResponse extends \Google\Collection
{
  protected $collection_key = 'intents';
  protected $conflictingResourcesType = GoogleCloudDialogflowCxV3beta1ImportIntentsResponseConflictingResources::class;
  protected $conflictingResourcesDataType = '';
  
  public $intents;

  
  public function setConflictingResources(GoogleCloudDialogflowCxV3beta1ImportIntentsResponseConflictingResources $conflictingResources)
  {
    $this->conflictingResources = $conflictingResources;
  }
  
  public function getConflictingResources()
  {
    return $this->conflictingResources;
  }
  
  public function setIntents($intents)
  {
    $this->intents = $intents;
  }
  
  public function getIntents()
  {
    return $this->intents;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1ImportIntentsResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1ImportIntentsResponse');
