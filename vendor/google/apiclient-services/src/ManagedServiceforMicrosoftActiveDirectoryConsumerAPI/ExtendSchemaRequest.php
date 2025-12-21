<?php


namespace Google\Service\ManagedServiceforMicrosoftActiveDirectoryConsumerAPI;

class ExtendSchemaRequest extends \Google\Model
{
  
  public $description;
  
  public $fileContents;
  
  public $gcsPath;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setFileContents($fileContents)
  {
    $this->fileContents = $fileContents;
  }
  
  public function getFileContents()
  {
    return $this->fileContents;
  }
  
  public function setGcsPath($gcsPath)
  {
    $this->gcsPath = $gcsPath;
  }
  
  public function getGcsPath()
  {
    return $this->gcsPath;
  }
}


class_alias(ExtendSchemaRequest::class, 'Google_Service_ManagedServiceforMicrosoftActiveDirectoryConsumerAPI_ExtendSchemaRequest');
