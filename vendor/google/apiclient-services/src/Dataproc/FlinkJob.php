<?php


namespace Google\Service\Dataproc;

class FlinkJob extends \Google\Collection
{
  protected $collection_key = 'jarFileUris';
  
  public $args;
  
  public $jarFileUris;
  protected $loggingConfigType = LoggingConfig::class;
  protected $loggingConfigDataType = '';
  
  public $mainClass;
  
  public $mainJarFileUri;
  
  public $properties;
  
  public $savepointUri;

  
  public function setArgs($args)
  {
    $this->args = $args;
  }
  
  public function getArgs()
  {
    return $this->args;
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
  
  public function setSavepointUri($savepointUri)
  {
    $this->savepointUri = $savepointUri;
  }
  
  public function getSavepointUri()
  {
    return $this->savepointUri;
  }
}


class_alias(FlinkJob::class, 'Google_Service_Dataproc_FlinkJob');
