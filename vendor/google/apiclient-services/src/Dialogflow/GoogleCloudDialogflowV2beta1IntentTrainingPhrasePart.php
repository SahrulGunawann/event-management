<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1IntentTrainingPhrasePart extends \Google\Model
{
  
  public $alias;
  
  public $entityType;
  
  public $text;
  
  public $userDefined;

  
  public function setAlias($alias)
  {
    $this->alias = $alias;
  }
  
  public function getAlias()
  {
    return $this->alias;
  }
  
  public function setEntityType($entityType)
  {
    $this->entityType = $entityType;
  }
  
  public function getEntityType()
  {
    return $this->entityType;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
  
  public function setUserDefined($userDefined)
  {
    $this->userDefined = $userDefined;
  }
  
  public function getUserDefined()
  {
    return $this->userDefined;
  }
}


class_alias(GoogleCloudDialogflowV2beta1IntentTrainingPhrasePart::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1IntentTrainingPhrasePart');
