<?php


namespace Google\Service\CloudDeploy;

class SkaffoldGCSSource extends \Google\Model
{
  
  public $path;
  
  public $source;

  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
}


class_alias(SkaffoldGCSSource::class, 'Google_Service_CloudDeploy_SkaffoldGCSSource');
