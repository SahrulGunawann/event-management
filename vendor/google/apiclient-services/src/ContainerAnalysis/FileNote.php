<?php


namespace Google\Service\ContainerAnalysis;

class FileNote extends \Google\Collection
{
  protected $collection_key = 'checksum';
  public $checksum;
  public $fileType;
  public $title;

  public function setChecksum($checksum)
  {
    $this->checksum = $checksum;
  }
  public function getChecksum()
  {
    return $this->checksum;
  }
  public function setFileType($fileType)
  {
    $this->fileType = $fileType;
  }
  public function getFileType()
  {
    return $this->fileType;
  }
  public function setTitle($title)
  {
    $this->title = $title;
  }
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(FileNote::class, 'Google_Service_ContainerAnalysis_FileNote');
