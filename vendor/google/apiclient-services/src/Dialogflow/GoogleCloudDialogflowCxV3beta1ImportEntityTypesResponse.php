<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1ImportEntityTypesResponse extends \Google\Collection
{
  protected $collection_key = 'entityTypes';
  protected $conflictingResourcesType = GoogleCloudDialogflowCxV3beta1ImportEntityTypesResponseConflictingResources::class;
  protected $conflictingResourcesDataType = '';
  
  public $entityTypes;

  
  public function setConflictingResources(GoogleCloudDialogflowCxV3beta1ImportEntityTypesResponseConflictingResources $conflictingResources)
  {
    $this->conflictingResources = $conflictingResources;
  }
  
  public function getConflictingResources()
  {
    return $this->conflictingResources;
  }
  
  public function setEntityTypes($entityTypes)
  {
    $this->entityTypes = $entityTypes;
  }
  
  public function getEntityTypes()
  {
    return $this->entityTypes;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1ImportEntityTypesResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1ImportEntityTypesResponse');
