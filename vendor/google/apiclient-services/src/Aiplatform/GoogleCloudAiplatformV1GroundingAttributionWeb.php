<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GroundingAttributionWeb extends \Google\Model
{
  
  public $title;
  
  public $uri;

  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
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


class_alias(GoogleCloudAiplatformV1GroundingAttributionWeb::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GroundingAttributionWeb');
