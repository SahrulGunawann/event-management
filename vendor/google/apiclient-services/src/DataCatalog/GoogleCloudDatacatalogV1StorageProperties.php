<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1StorageProperties extends \Google\Collection
{
  protected $collection_key = 'filePattern';
  
  public $filePattern;
  
  public $fileType;

  
  public function setFilePattern($filePattern)
  {
    $this->filePattern = $filePattern;
  }
  
  public function getFilePattern()
  {
    return $this->filePattern;
  }
  
  public function setFileType($fileType)
  {
    $this->fileType = $fileType;
  }
  
  public function getFileType()
  {
    return $this->fileType;
  }
}


class_alias(GoogleCloudDatacatalogV1StorageProperties::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1StorageProperties');
