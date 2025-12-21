<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PublisherModelResourceReference extends \Google\Model
{
  
  public $description;
  
  public $resourceName;
  
  public $uri;
  
  public $useCase;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
  
  public function setUseCase($useCase)
  {
    $this->useCase = $useCase;
  }
  
  public function getUseCase()
  {
    return $this->useCase;
  }
}


class_alias(GoogleCloudAiplatformV1PublisherModelResourceReference::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PublisherModelResourceReference');
