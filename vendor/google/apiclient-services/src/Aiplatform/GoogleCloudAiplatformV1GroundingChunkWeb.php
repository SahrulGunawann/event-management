<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GroundingChunkWeb extends \Google\Model
{
  
  public $domain;
  
  public $title;
  
  public $uri;

  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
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


class_alias(GoogleCloudAiplatformV1GroundingChunkWeb::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GroundingChunkWeb');
