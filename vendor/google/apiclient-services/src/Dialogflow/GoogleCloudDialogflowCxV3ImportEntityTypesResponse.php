<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ImportEntityTypesResponse extends \Google\Collection
{
  protected $collection_key = 'entityTypes';
  protected $conflictingResourcesType = GoogleCloudDialogflowCxV3ImportEntityTypesResponseConflictingResources::class;
  protected $conflictingResourcesDataType = '';
  
  public $entityTypes;

  
  public function setConflictingResources(GoogleCloudDialogflowCxV3ImportEntityTypesResponseConflictingResources $conflictingResources)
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


class_alias(GoogleCloudDialogflowCxV3ImportEntityTypesResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ImportEntityTypesResponse');
