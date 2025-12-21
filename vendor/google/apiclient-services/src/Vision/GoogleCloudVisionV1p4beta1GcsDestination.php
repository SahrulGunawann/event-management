<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p4beta1GcsDestination extends \Google\Model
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


class_alias(GoogleCloudVisionV1p4beta1GcsDestination::class, 'Google_Service_Vision_GoogleCloudVisionV1p4beta1GcsDestination');
