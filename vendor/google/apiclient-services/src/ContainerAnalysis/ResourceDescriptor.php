<?php


namespace Google\Service\ContainerAnalysis;

class ResourceDescriptor extends \Google\Model
{
  
  public $annotations;
  
  public $content;
  
  public $digest;
  
  public $downloadLocation;
  
  public $mediaType;
  
  public $name;
  
  public $uri;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setDigest($digest)
  {
    $this->digest = $digest;
  }
  
  public function getDigest()
  {
    return $this->digest;
  }
  
  public function setDownloadLocation($downloadLocation)
  {
    $this->downloadLocation = $downloadLocation;
  }
  
  public function getDownloadLocation()
  {
    return $this->downloadLocation;
  }
  
  public function setMediaType($mediaType)
  {
    $this->mediaType = $mediaType;
  }
  
  public function getMediaType()
  {
    return $this->mediaType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(ResourceDescriptor::class, 'Google_Service_ContainerAnalysis_ResourceDescriptor');
