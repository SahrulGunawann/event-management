<?php


namespace Google\Service\Dataproc;

class PySparkBatch extends \Google\Collection
{
  protected $collection_key = 'pythonFileUris';
  
  public $archiveUris;
  
  public $args;
  
  public $fileUris;
  
  public $jarFileUris;
  
  public $mainPythonFileUri;
  
  public $pythonFileUris;

  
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
  
  public function setMainPythonFileUri($mainPythonFileUri)
  {
    $this->mainPythonFileUri = $mainPythonFileUri;
  }
  
  public function getMainPythonFileUri()
  {
    return $this->mainPythonFileUri;
  }
  
  public function setPythonFileUris($pythonFileUris)
  {
    $this->pythonFileUris = $pythonFileUris;
  }
  
  public function getPythonFileUris()
  {
    return $this->pythonFileUris;
  }
}


class_alias(PySparkBatch::class, 'Google_Service_Dataproc_PySparkBatch');
