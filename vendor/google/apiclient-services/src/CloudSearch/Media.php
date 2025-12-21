<?php


namespace Google\Service\CloudSearch;

class Media extends \Google\Model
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


class_alias(Media::class, 'Google_Service_CloudSearch_Media');
