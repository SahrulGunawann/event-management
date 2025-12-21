<?php


namespace Google\Service\ServiceConsumerManagement;

class SourceContext extends \Google\Model
{
  
  public $fileName;

  
  public function setFileName($fileName)
  {
    $this->fileName = $fileName;
  }
  
  public function getFileName()
  {
    return $this->fileName;
  }
}


class_alias(SourceContext::class, 'Google_Service_ServiceConsumerManagement_SourceContext');
