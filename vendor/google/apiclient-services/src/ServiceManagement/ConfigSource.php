<?php


namespace Google\Service\ServiceManagement;

class ConfigSource extends \Google\Collection
{
  protected $collection_key = 'files';
  protected $filesType = ConfigFile::class;
  protected $filesDataType = 'array';
  
  public $id;

  
  public function setFiles($files)
  {
    $this->files = $files;
  }
  
  public function getFiles()
  {
    return $this->files;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
}


class_alias(ConfigSource::class, 'Google_Service_ServiceManagement_ConfigSource');
