<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1TaskSparkTaskConfig extends \Google\Collection
{
  protected $collection_key = 'fileUris';
  
  public $archiveUris;
  
  public $fileUris;
  protected $infrastructureSpecType = GoogleCloudDataplexV1TaskInfrastructureSpec::class;
  protected $infrastructureSpecDataType = '';
  
  public $mainClass;
  
  public $mainJarFileUri;
  
  public $pythonScriptFile;
  
  public $sqlScript;
  
  public $sqlScriptFile;

  
  public function setArchiveUris($archiveUris)
  {
    $this->archiveUris = $archiveUris;
  }
  
  public function getArchiveUris()
  {
    return $this->archiveUris;
  }
  
  public function setFileUris($fileUris)
  {
    $this->fileUris = $fileUris;
  }
  
  public function getFileUris()
  {
    return $this->fileUris;
  }
  
  public function setInfrastructureSpec(GoogleCloudDataplexV1TaskInfrastructureSpec $infrastructureSpec)
  {
    $this->infrastructureSpec = $infrastructureSpec;
  }
  
  public function getInfrastructureSpec()
  {
    return $this->infrastructureSpec;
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
  
  public function setPythonScriptFile($pythonScriptFile)
  {
    $this->pythonScriptFile = $pythonScriptFile;
  }
  
  public function getPythonScriptFile()
  {
    return $this->pythonScriptFile;
  }
  
  public function setSqlScript($sqlScript)
  {
    $this->sqlScript = $sqlScript;
  }
  
  public function getSqlScript()
  {
    return $this->sqlScript;
  }
  
  public function setSqlScriptFile($sqlScriptFile)
  {
    $this->sqlScriptFile = $sqlScriptFile;
  }
  
  public function getSqlScriptFile()
  {
    return $this->sqlScriptFile;
  }
}


class_alias(GoogleCloudDataplexV1TaskSparkTaskConfig::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1TaskSparkTaskConfig');
