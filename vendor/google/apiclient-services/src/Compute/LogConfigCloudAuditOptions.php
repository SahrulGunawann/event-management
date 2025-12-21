<?php


namespace Google\Service\Compute;

class LogConfigCloudAuditOptions extends \Google\Model
{
  
  public $logName;

  
  public function setLogName($logName)
  {
    $this->logName = $logName;
  }
  
  public function getLogName()
  {
    return $this->logName;
  }
}


class_alias(LogConfigCloudAuditOptions::class, 'Google_Service_Compute_LogConfigCloudAuditOptions');
