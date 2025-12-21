<?php


namespace Google\Service\AndroidManagement;

class FilePushedEvent extends \Google\Model
{
  
  public $filePath;

  
  public function setFilePath($filePath)
  {
    $this->filePath = $filePath;
  }
  
  public function getFilePath()
  {
    return $this->filePath;
  }
}


class_alias(FilePushedEvent::class, 'Google_Service_AndroidManagement_FilePushedEvent');
