<?php


namespace Google\Service\CloudAsset;

class GcsDestination extends \Google\Model
{
  
  public $uri;
  
  public $uriPrefix;

  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
  
  public function setUriPrefix($uriPrefix)
  {
    $this->uriPrefix = $uriPrefix;
  }
  
  public function getUriPrefix()
  {
    return $this->uriPrefix;
  }
}


class_alias(GcsDestination::class, 'Google_Service_CloudAsset_GcsDestination');
