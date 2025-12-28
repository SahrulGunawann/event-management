<?php


namespace Google\Service\Bigquery;

class SparkOptions extends \Google\Collection
{
  protected $collection_key = 'pyFileUris';
  
  public $archiveUris;
  
  public $connection;
  
  public $containerImage;
  
  public $fileUris;
  
  public $jarUris;
  
  public $mainClass;
  
  public $mainFileUri;
  
  public $properties;
  
  public $pyFileUris;
  
  public $runtimeVersion;

  
  public function setArchiveUris($archiveUris)
  {
    $this->archiveUris = $archiveUris;
  }
  
  public function getArchiveUris()
  {
    return $this->archiveUris;
  }
  
  public function setConnection($connection)
  {
    $this->connection = $connection;
  }
  
  public function getConnection()
  {
    return $this->connection;
  }
  
  public function setContainerImage($containerImage)
  {
    $this->containerImage = $containerImage;
  }
  
  public function getContainerImage()
  {
    return $this->containerImage;
  }
  
  public function setFileUris($fileUris)
  {
    $this->fileUris = $fileUris;
  }
  
  public function getFileUris()
  {
    return $this->fileUris;
  }
  
  public function setJarUris($jarUris)
  {
    $this->jarUris = $jarUris;
  }
  
  public function getJarUris()
  {
    return $this->jarUris;
  }
  
  public function setMainClass($mainClass)
  {
    $this->mainClass = $mainClass;
  }
  
  public function getMainClass()
  {
    return $this->mainClass;
  }
  
  public function setMainFileUri($mainFileUri)
  {
    $this->mainFileUri = $mainFileUri;
  }
  
  public function getMainFileUri()
  {
    return $this->mainFileUri;
  }
  
  public function setProperties($properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
  
  public function setPyFileUris($pyFileUris)
  {
    $this->pyFileUris = $pyFileUris;
  }
  
  public function getPyFileUris()
  {
    return $this->pyFileUris;
  }
  
  public function setRuntimeVersion($runtimeVersion)
  {
    $this->runtimeVersion = $runtimeVersion;
  }
  
  public function getRuntimeVersion()
  {
    return $this->runtimeVersion;
  }
}


class_alias(SparkOptions::class, 'Google_Service_Bigquery_SparkOptions');
