<?php


namespace Google\Service\ServiceManagement;

class ConfigFile extends \Google\Model
{
  
  public const FILE_TYPE_FILE_TYPE_UNSPECIFIED = 'FILE_TYPE_UNSPECIFIED';
  
  public const FILE_TYPE_SERVICE_CONFIG_YAML = 'SERVICE_CONFIG_YAML';
  
  public const FILE_TYPE_OPEN_API_JSON = 'OPEN_API_JSON';
  
  public const FILE_TYPE_OPEN_API_YAML = 'OPEN_API_YAML';
  
  public const FILE_TYPE_FILE_DESCRIPTOR_SET_PROTO = 'FILE_DESCRIPTOR_SET_PROTO';
  
  public const FILE_TYPE_PROTO_FILE = 'PROTO_FILE';
  
  public $fileContents;
  
  public $filePath;
  
  public $fileType;

  
  public function setFileContents($fileContents)
  {
    $this->fileContents = $fileContents;
  }
  
  public function getFileContents()
  {
    return $this->fileContents;
  }
  
  public function setFilePath($filePath)
  {
    $this->filePath = $filePath;
  }
  
  public function getFilePath()
  {
    return $this->filePath;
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


class_alias(ConfigFile::class, 'Google_Service_ServiceManagement_ConfigFile');
