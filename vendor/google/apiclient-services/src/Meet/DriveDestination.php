<?php


namespace Google\Service\Meet;

class DriveDestination extends \Google\Model
{
  
  public $exportUri;
  
  public $file;

  
  public function setExportUri($exportUri)
  {
    $this->exportUri = $exportUri;
  }
  
  public function getExportUri()
  {
    return $this->exportUri;
  }
  
  public function setFile($file)
  {
    $this->file = $file;
  }
  
  public function getFile()
  {
    return $this->file;
  }
}


class_alias(DriveDestination::class, 'Google_Service_Meet_DriveDestination');
