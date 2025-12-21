<?php


namespace Google\Service\Dataflow;

class FileIODetails extends \Google\Model
{
  
  public $filePattern;

  
  public function setFilePattern($filePattern)
  {
    $this->filePattern = $filePattern;
  }
  
  public function getFilePattern()
  {
    return $this->filePattern;
  }
}


class_alias(FileIODetails::class, 'Google_Service_Dataflow_FileIODetails');
