<?php


namespace Google\Service\CloudFunctions;

class SecretVersion extends \Google\Model
{
  
  public $path;
  
  public $version;

  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(SecretVersion::class, 'Google_Service_CloudFunctions_SecretVersion');
