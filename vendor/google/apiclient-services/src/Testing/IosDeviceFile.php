<?php


namespace Google\Service\Testing;

class IosDeviceFile extends \Google\Model
{
  
  public $bundleId;
  protected $contentType = FileReference::class;
  protected $contentDataType = '';
  
  public $devicePath;

  
  public function setBundleId($bundleId)
  {
    $this->bundleId = $bundleId;
  }
  
  public function getBundleId()
  {
    return $this->bundleId;
  }
  
  public function setContent(FileReference $content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setDevicePath($devicePath)
  {
    $this->devicePath = $devicePath;
  }
  
  public function getDevicePath()
  {
    return $this->devicePath;
  }
}


class_alias(IosDeviceFile::class, 'Google_Service_Testing_IosDeviceFile');
