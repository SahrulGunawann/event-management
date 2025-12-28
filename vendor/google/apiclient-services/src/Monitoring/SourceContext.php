<?php


namespace Google\Service\Monitoring;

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


class_alias(SourceContext::class, 'Google_Service_Monitoring_SourceContext');
