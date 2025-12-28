<?php


namespace Google\Service\AndroidManagement;

class FilePulledEvent extends \Google\Model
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


class_alias(FilePulledEvent::class, 'Google_Service_AndroidManagement_FilePulledEvent');
