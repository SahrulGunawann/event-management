<?php


namespace Google\Service\Storagetransfer;

class PosixFilesystem extends \Google\Model
{
  
  public $rootDirectory;

  
  public function setRootDirectory($rootDirectory)
  {
    $this->rootDirectory = $rootDirectory;
  }
  
  public function getRootDirectory()
  {
    return $this->rootDirectory;
  }
}


class_alias(PosixFilesystem::class, 'Google_Service_Storagetransfer_PosixFilesystem');
