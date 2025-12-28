<?php


namespace Google\Service\AndroidPublisher;

class GeneratedAssetPackSlice extends \Google\Model
{
  
  public $downloadId;
  
  public $moduleName;
  
  public $sliceId;
  
  public $version;

  
  public function setDownloadId($downloadId)
  {
    $this->downloadId = $downloadId;
  }
  
  public function getDownloadId()
  {
    return $this->downloadId;
  }
  
  public function setModuleName($moduleName)
  {
    $this->moduleName = $moduleName;
  }
  
  public function getModuleName()
  {
    return $this->moduleName;
  }
  
  public function setSliceId($sliceId)
  {
    $this->sliceId = $sliceId;
  }
  
  public function getSliceId()
  {
    return $this->sliceId;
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


class_alias(GeneratedAssetPackSlice::class, 'Google_Service_AndroidPublisher_GeneratedAssetPackSlice');
