<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2CloudLoggingEntry extends \Google\Model
{
  
  public $insertId;
  
  public $logId;
  
  public $resourceContainer;
  
  public $timestamp;

  
  public function setInsertId($insertId)
  {
    $this->insertId = $insertId;
  }
  
  public function getInsertId()
  {
    return $this->insertId;
  }
  
  public function setLogId($logId)
  {
    $this->logId = $logId;
  }
  
  public function getLogId()
  {
    return $this->logId;
  }
  
  public function setResourceContainer($resourceContainer)
  {
    $this->resourceContainer = $resourceContainer;
  }
  
  public function getResourceContainer()
  {
    return $this->resourceContainer;
  }
  
  public function setTimestamp($timestamp)
  {
    $this->timestamp = $timestamp;
  }
  
  public function getTimestamp()
  {
    return $this->timestamp;
  }
}


class_alias(GoogleCloudSecuritycenterV2CloudLoggingEntry::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2CloudLoggingEntry');
