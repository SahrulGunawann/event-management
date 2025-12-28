<?php


namespace Google\Service\MigrationCenterAPI;

class OpenFileDetails extends \Google\Model
{
  
  public $command;
  
  public $filePath;
  
  public $fileType;
  
  public $user;

  
  public function setCommand($command)
  {
    $this->command = $command;
  }
  
  public function getCommand()
  {
    return $this->command;
  }
  
  public function setFilePath($filePath)
  {
    $this->filePath = $filePath;
  }
  
  public function getFilePath()
  {
    return $this->filePath;
  }
  
  public function setFileType($fileType)
  {
    $this->fileType = $fileType;
  }
  
  public function getFileType()
  {
    return $this->fileType;
  }
  
  public function setUser($user)
  {
    $this->user = $user;
  }
  
  public function getUser()
  {
    return $this->user;
  }
}


class_alias(OpenFileDetails::class, 'Google_Service_MigrationCenterAPI_OpenFileDetails');
