<?php


namespace Google\Service\DisplayVideo;

class GoogleBytestreamMedia extends \Google\Model
{
  
  public $resourceName;

  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
}


class_alias(GoogleBytestreamMedia::class, 'Google_Service_DisplayVideo_GoogleBytestreamMedia');
