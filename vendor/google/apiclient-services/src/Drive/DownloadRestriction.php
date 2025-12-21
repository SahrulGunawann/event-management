<?php


namespace Google\Service\Drive;

class DownloadRestriction extends \Google\Model
{
  
  public $restrictedForReaders;
  
  public $restrictedForWriters;

  
  public function setRestrictedForReaders($restrictedForReaders)
  {
    $this->restrictedForReaders = $restrictedForReaders;
  }
  
  public function getRestrictedForReaders()
  {
    return $this->restrictedForReaders;
  }
  
  public function setRestrictedForWriters($restrictedForWriters)
  {
    $this->restrictedForWriters = $restrictedForWriters;
  }
  
  public function getRestrictedForWriters()
  {
    return $this->restrictedForWriters;
  }
}


class_alias(DownloadRestriction::class, 'Google_Service_Drive_DownloadRestriction');
