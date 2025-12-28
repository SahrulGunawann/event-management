<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1TaskNotebookTaskConfig extends \Google\Collection
{
  protected $collection_key = 'fileUris';
  
  public $archiveUris;
  
  public $fileUris;
  protected $infrastructureSpecType = GoogleCloudDataplexV1TaskInfrastructureSpec::class;
  protected $infrastructureSpecDataType = '';
  
  public $notebook;

  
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
  
  public function setNotebook($notebook)
  {
    $this->notebook = $notebook;
  }
  
  public function getNotebook()
  {
    return $this->notebook;
  }
}


class_alias(GoogleCloudDataplexV1TaskNotebookTaskConfig::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1TaskNotebookTaskConfig');
