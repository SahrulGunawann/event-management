<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1ImportIntentsResponseConflictingResources extends \Google\Collection
{
  protected $collection_key = 'intentDisplayNames';
  
  public $entityDisplayNames;
  
  public $intentDisplayNames;

  
  public function setEntityDisplayNames($entityDisplayNames)
  {
    $this->entityDisplayNames = $entityDisplayNames;
  }
  
  public function getEntityDisplayNames()
  {
    return $this->entityDisplayNames;
  }
  
  public function setIntentDisplayNames($intentDisplayNames)
  {
    $this->intentDisplayNames = $intentDisplayNames;
  }
  
  public function getIntentDisplayNames()
  {
    return $this->intentDisplayNames;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1ImportIntentsResponseConflictingResources::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1ImportIntentsResponseConflictingResources');
