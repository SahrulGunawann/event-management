<?php


namespace Google\Service\Dataproc;

class HadoopJob extends \Google\Collection
{
  protected $collection_key = 'jarFileUris';
  
  public $archiveUris;
  
  public $args;
  
  public $fileUris;
  
  public $jarFileUris;
  protected $loggingConfigType = LoggingConfig::class;
  protected $loggingConfigDataType = '';
  
  public $mainClass;
  
  public $mainJarFileUri;
  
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
  
  public function setJarFileUris($jarFileUris)
  {
    $this->jarFileUris = $jarFileUris;
  }
  
  public function getJarFileUris()
  {
    return $this->jarFileUris;
  }
  
  public function setLoggingConfig(LoggingConfig $loggingConfig)
  {
    $this->loggingConfig = $loggingConfig;
  }
  
  public function getLoggingConfig()
  {
    return $this->loggingConfig;
  }
  
  public function setMainClass($mainClass)
  {
    $this->mainClass = $mainClass;
  }
  
  public function getMainClass()
  {
    return $this->mainClass;
  }
  
  public function setMainJarFileUri($mainJarFileUri)
  {
    $this->mainJarFileUri = $mainJarFileUri;
  }
  
  public function getMainJarFileUri()
  {
    return $this->mainJarFileUri;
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


class_alias(HadoopJob::class, 'Google_Service_Dataproc_HadoopJob');
