<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1DialogflowSource extends \Google\Model
{
  
  public $audioUri;
  
  public $dialogflowConversation;

  
  public function setAudioUri($audioUri)
  {
    $this->audioUri = $audioUri;
  }
  
  public function getAudioUri()
  {
    return $this->audioUri;
  }
  
  public function setDialogflowConversation($dialogflowConversation)
  {
    $this->dialogflowConversation = $dialogflowConversation;
  }
  
  public function getDialogflowConversation()
  {
    return $this->dialogflowConversation;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1DialogflowSource::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1DialogflowSource');
