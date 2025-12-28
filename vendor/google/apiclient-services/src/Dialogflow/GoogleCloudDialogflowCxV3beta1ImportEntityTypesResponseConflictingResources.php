<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1ImportEntityTypesResponseConflictingResources extends \Google\Collection
{
  protected $collection_key = 'entityTypeDisplayNames';
  
  public $entityDisplayNames;
  
  public $entityTypeDisplayNames;

  
  public function setEntityDisplayNames($entityDisplayNames)
  {
    $this->entityDisplayNames = $entityDisplayNames;
  }
  
  public function getEntityDisplayNames()
  {
    return $this->entityDisplayNames;
  }
  
  public function setEntityTypeDisplayNames($entityTypeDisplayNames)
  {
    $this->entityTypeDisplayNames = $entityTypeDisplayNames;
  }
  
  public function getEntityTypeDisplayNames()
  {
    return $this->entityTypeDisplayNames;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1ImportEntityTypesResponseConflictingResources::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1ImportEntityTypesResponseConflictingResources');
