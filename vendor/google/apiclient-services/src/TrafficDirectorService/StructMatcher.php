<?php


namespace Google\Service\TrafficDirectorService;

class StructMatcher extends \Google\Collection
{
  protected $collection_key = 'path';
  protected $pathType = PathSegment::class;
  protected $pathDataType = 'array';
  protected $valueType = ValueMatcher::class;
  protected $valueDataType = '';

  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setValue(ValueMatcher $value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(StructMatcher::class, 'Google_Service_TrafficDirectorService_StructMatcher');
