<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2GcsDestination extends \Google\Model
{
  
  public $uri;

  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(GoogleCloudDialogflowV2GcsDestination::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2GcsDestination');
