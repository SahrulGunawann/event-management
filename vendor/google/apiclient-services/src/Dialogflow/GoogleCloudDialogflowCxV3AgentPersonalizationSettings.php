<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3AgentPersonalizationSettings extends \Google\Model
{
  
  public $defaultEndUserMetadata;

  
  public function setDefaultEndUserMetadata($defaultEndUserMetadata)
  {
    $this->defaultEndUserMetadata = $defaultEndUserMetadata;
  }
  
  public function getDefaultEndUserMetadata()
  {
    return $this->defaultEndUserMetadata;
  }
}


class_alias(GoogleCloudDialogflowCxV3AgentPersonalizationSettings::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3AgentPersonalizationSettings');
