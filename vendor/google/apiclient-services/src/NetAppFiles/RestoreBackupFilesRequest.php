<?php


namespace Google\Service\NetAppFiles;

class RestoreBackupFilesRequest extends \Google\Collection
{
  protected $collection_key = 'fileList';
  
  public $backup;
  
  public $fileList;
  
  public $restoreDestinationPath;

  
  public function setBackup($backup)
  {
    $this->backup = $backup;
  }
  
  public function getBackup()
  {
    return $this->backup;
  }
  
  public function setFileList($fileList)
  {
    $this->fileList = $fileList;
  }
  
  public function getFileList()
  {
    return $this->fileList;
  }
  
  public function setRestoreDestinationPath($restoreDestinationPath)
  {
    $this->restoreDestinationPath = $restoreDestinationPath;
  }
  
  public function getRestoreDestinationPath()
  {
    return $this->restoreDestinationPath;
  }
}


class_alias(RestoreBackupFilesRequest::class, 'Google_Service_NetAppFiles_RestoreBackupFilesRequest');
