<?php


namespace Google\Service\CloudRun;

class GoogleDevtoolsCloudbuildV1UploadedPythonPackage extends \Google\Model
{
  
  public $artifactRegistryPackage;
  protected $fileHashesType = GoogleDevtoolsCloudbuildV1FileHashes::class;
  protected $fileHashesDataType = '';
  protected $pushTimingType = GoogleDevtoolsCloudbuildV1TimeSpan::class;
  protected $pushTimingDataType = '';
  
  public $uri;

  
  public function setArtifactRegistryPackage($artifactRegistryPackage)
  {
    $this->artifactRegistryPackage = $artifactRegistryPackage;
  }
  
  public function getArtifactRegistryPackage()
  {
    return $this->artifactRegistryPackage;
  }
  
  public function setFileHashes(GoogleDevtoolsCloudbuildV1FileHashes $fileHashes)
  {
    $this->fileHashes = $fileHashes;
  }
  
  public function getFileHashes()
  {
    return $this->fileHashes;
  }
  
  public function setPushTiming(GoogleDevtoolsCloudbuildV1TimeSpan $pushTiming)
  {
    $this->pushTiming = $pushTiming;
  }
  
  public function getPushTiming()
  {
    return $this->pushTiming;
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


class_alias(GoogleDevtoolsCloudbuildV1UploadedPythonPackage::class, 'Google_Service_CloudRun_GoogleDevtoolsCloudbuildV1UploadedPythonPackage');
