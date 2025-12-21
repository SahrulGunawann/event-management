<?php


namespace Google\Service\Testing;

class GoogleCloudStorage extends \Google\Model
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


class_alias(GoogleCloudStorage::class, 'Google_Service_Testing_GoogleCloudStorage');
