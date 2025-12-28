<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ResourceName extends \Google\Model
{
  
  public $displayName;
  
  public $name;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudDialogflowCxV3ResourceName::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ResourceName');
