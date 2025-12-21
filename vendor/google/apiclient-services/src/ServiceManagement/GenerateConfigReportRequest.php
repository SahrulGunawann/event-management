<?php


namespace Google\Service\ServiceManagement;

class GenerateConfigReportRequest extends \Google\Model
{
  
  public $newConfig;
  
  public $oldConfig;

  
  public function setNewConfig($newConfig)
  {
    $this->newConfig = $newConfig;
  }
  
  public function getNewConfig()
  {
    return $this->newConfig;
  }
  
  public function setOldConfig($oldConfig)
  {
    $this->oldConfig = $oldConfig;
  }
  
  public function getOldConfig()
  {
    return $this->oldConfig;
  }
}


class_alias(GenerateConfigReportRequest::class, 'Google_Service_ServiceManagement_GenerateConfigReportRequest');
