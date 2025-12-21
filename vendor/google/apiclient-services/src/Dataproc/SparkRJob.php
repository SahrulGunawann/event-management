<?php


namespace Google\Service\Dataproc;

class SparkRJob extends \Google\Collection
{
  protected $collection_key = 'fileUris';
  
  public $archiveUris;
  
  public $args;
  
  public $fileUris;
  protected $loggingConfigType = LoggingConfig::class;
  protected $loggingConfigDataType = '';
  
  public $mainRFileUri;
  
  public $properties;

  
  public function setArchiveUris($archiveUris)
  {
    $this->archiveUris = $archiveUris;
  }
  
  public function getArchiveUris()
  {
    return $this->archiveUris;
  }
  
  public function setArgs($args)
  {
    $this->args = $args;
  }
  
  public function getArgs()
  {
    return $this->args;
  }
  
  public function setFileUris($fileUris)
  {
    $this->fileUris = $fileUris;
  }
  
  public function getFileUris()
  {
    return $this->fileUris;
  }
  
  public function setLoggingConfig(LoggingConfig $loggingConfig)
  {
    $this->loggingConfig = $loggingConfig;
  }
  
  public function getLoggingConfig()
  {
    return $this->loggingConfig;
  }
  
  public function setMainRFileUri($mainRFileUri)
  {
    $this->mainRFileUri = $mainRFileUri;
  }
  
  public function getMainRFileUri()
  {
    return $this->mainRFileUri;
  }
  
  public function setProperties($properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
}


class_alias(SparkRJob::class, 'Google_Service_Dataproc_SparkRJob');
