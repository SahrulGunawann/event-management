<?php


namespace Google\Service\Testing;

class RegularFile extends \Google\Model
{
  protected $contentType = FileReference::class;
  protected $contentDataType = '';
  
  public $devicePath;

  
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


class_alias(RegularFile::class, 'Google_Service_Testing_RegularFile');
