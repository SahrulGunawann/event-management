<?php


namespace Google\Service\Testing;

class FileReference extends \Google\Model
{
  
  public $gcsPath;

  
  public function setGcsPath($gcsPath)
  {
    $this->gcsPath = $gcsPath;
  }
  
  public function getGcsPath()
  {
    return $this->gcsPath;
  }
}


class_alias(FileReference::class, 'Google_Service_Testing_FileReference');
