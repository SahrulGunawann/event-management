<?php


namespace Google\Service\Vision;

class ReferenceImage extends \Google\Collection
{
  protected $collection_key = 'boundingPolys';
  protected $boundingPolysType = BoundingPoly::class;
  protected $boundingPolysDataType = 'array';
  
  public $name;
  
  public $uri;

  
  public function setBoundingPolys($boundingPolys)
  {
    $this->boundingPolys = $boundingPolys;
  }
  
  public function getBoundingPolys()
  {
    return $this->boundingPolys;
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


class_alias(ReferenceImage::class, 'Google_Service_Vision_ReferenceImage');
