<?php


namespace Google\Service\NetAppFiles;

class RestoreParameters extends \Google\Model
{
  
  public $sourceBackup;
  
  public $sourceSnapshot;

  
  public function setSourceBackup($sourceBackup)
  {
    $this->sourceBackup = $sourceBackup;
  }
  
  public function getSourceBackup()
  {
    return $this->sourceBackup;
  }
  
  public function setSourceSnapshot($sourceSnapshot)
  {
    $this->sourceSnapshot = $sourceSnapshot;
  }
  
  public function getSourceSnapshot()
  {
    return $this->sourceSnapshot;
  }
}


class_alias(RestoreParameters::class, 'Google_Service_NetAppFiles_RestoreParameters');
