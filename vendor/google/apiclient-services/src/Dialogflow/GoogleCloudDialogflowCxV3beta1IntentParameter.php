<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1IntentParameter extends \Google\Model
{
  
  public $entityType;
  
  public $id;
  
  public $isList;
  
  public $redact;

  
  public function setEntityType($entityType)
  {
    $this->entityType = $entityType;
  }
  
  public function getEntityType()
  {
    return $this->entityType;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setIsList($isList)
  {
    $this->isList = $isList;
  }
  
  public function getIsList()
  {
    return $this->isList;
  }
  
  public function setRedact($redact)
  {
    $this->redact = $redact;
  }
  
  public function getRedact()
  {
    return $this->redact;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1IntentParameter::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1IntentParameter');
