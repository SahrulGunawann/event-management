<?php


namespace Google\Service\Dataform;

class ReadFileResponse extends \Google\Model
{
  
  public $fileContents;

  
  public function setFileContents($fileContents)
  {
    $this->fileContents = $fileContents;
  }
  
  public function getFileContents()
  {
    return $this->fileContents;
  }
}


class_alias(ReadFileResponse::class, 'Google_Service_Dataform_ReadFileResponse');
