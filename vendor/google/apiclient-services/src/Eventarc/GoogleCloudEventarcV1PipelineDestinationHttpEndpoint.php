<?php


namespace Google\Service\Eventarc;

class GoogleCloudEventarcV1PipelineDestinationHttpEndpoint extends \Google\Model
{
  
  public $messageBindingTemplate;
  
  public $uri;

  
  public function setMessageBindingTemplate($messageBindingTemplate)
  {
    $this->messageBindingTemplate = $messageBindingTemplate;
  }
  
  public function getMessageBindingTemplate()
  {
    return $this->messageBindingTemplate;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(GoogleCloudEventarcV1PipelineDestinationHttpEndpoint::class, 'Google_Service_Eventarc_GoogleCloudEventarcV1PipelineDestinationHttpEndpoint');
