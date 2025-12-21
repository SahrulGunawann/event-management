<?php


namespace Google\Service\AndroidPublisher;

class ExpansionFile extends \Google\Model
{
  
  public $fileSize;
  
  public $referencesVersion;

  
  public function setFileSize($fileSize)
  {
    $this->fileSize = $fileSize;
  }
  
  public function getFileSize()
  {
    return $this->fileSize;
  }
  
  public function setReferencesVersion($referencesVersion)
  {
    $this->referencesVersion = $referencesVersion;
  }
  
  public function getReferencesVersion()
  {
    return $this->referencesVersion;
  }
}


class_alias(ExpansionFile::class, 'Google_Service_AndroidPublisher_ExpansionFile');
