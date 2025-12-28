<?php


namespace Google\Service\Dataproc;

class SparkRBatch extends \Google\Collection
{
  protected $collection_key = 'fileUris';
  
  public $archiveUris;
  
  public $args;
  
  public $fileUris;
  
  public $mainRFileUri;

  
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
  
  public function setMainRFileUri($mainRFileUri)
  {
    $this->mainRFileUri = $mainRFileUri;
  }
  
  public function getMainRFileUri()
  {
    return $this->mainRFileUri;
  }
}


class_alias(SparkRBatch::class, 'Google_Service_Dataproc_SparkRBatch');
