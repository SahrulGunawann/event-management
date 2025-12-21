<?php


namespace Google\Service\CloudBuild;

class UploadedPythonPackage extends \Google\Model
{
  protected $fileHashesType = FileHashes::class;
  protected $fileHashesDataType = '';
  protected $pushTimingType = TimeSpan::class;
  protected $pushTimingDataType = '';
  
  public $uri;

  
  public function setFileHashes(FileHashes $fileHashes)
  {
    $this->fileHashes = $fileHashes;
  }
  
  public function getFileHashes()
  {
    return $this->fileHashes;
  }
  
  public function setPushTiming(TimeSpan $pushTiming)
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


class_alias(UploadedPythonPackage::class, 'Google_Service_CloudBuild_UploadedPythonPackage');
