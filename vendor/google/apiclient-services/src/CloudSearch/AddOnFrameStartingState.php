<?php


namespace Google\Service\CloudSearch;

class AddOnFrameStartingState extends \Google\Model
{
  
  public $additionalData;
  
  public $uri;

  
  public function setAdditionalData($additionalData)
  {
    $this->additionalData = $additionalData;
  }
  
  public function getAdditionalData()
  {
    return $this->additionalData;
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


class_alias(AddOnFrameStartingState::class, 'Google_Service_CloudSearch_AddOnFrameStartingState');
