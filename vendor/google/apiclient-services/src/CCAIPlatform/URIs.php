<?php


namespace Google\Service\CCAIPlatform;

class URIs extends \Google\Model
{
  
  public $chatBotUri;
  
  public $mediaUri;
  
  public $rootUri;
  
  public $virtualAgentStreamingServiceUri;

  
  public function setChatBotUri($chatBotUri)
  {
    $this->chatBotUri = $chatBotUri;
  }
  
  public function getChatBotUri()
  {
    return $this->chatBotUri;
  }
  
  public function setMediaUri($mediaUri)
  {
    $this->mediaUri = $mediaUri;
  }
  
  public function getMediaUri()
  {
    return $this->mediaUri;
  }
  
  public function setRootUri($rootUri)
  {
    $this->rootUri = $rootUri;
  }
  
  public function getRootUri()
  {
    return $this->rootUri;
  }
  
  public function setVirtualAgentStreamingServiceUri($virtualAgentStreamingServiceUri)
  {
    $this->virtualAgentStreamingServiceUri = $virtualAgentStreamingServiceUri;
  }
  
  public function getVirtualAgentStreamingServiceUri()
  {
    return $this->virtualAgentStreamingServiceUri;
  }
}


class_alias(URIs::class, 'Google_Service_CCAIPlatform_URIs');
