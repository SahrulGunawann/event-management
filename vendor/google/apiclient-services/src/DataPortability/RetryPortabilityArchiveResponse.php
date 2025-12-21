<?php


namespace Google\Service\DataPortability;

class RetryPortabilityArchiveResponse extends \Google\Model
{
  
  public $archiveJobId;

  
  public function setArchiveJobId($archiveJobId)
  {
    $this->archiveJobId = $archiveJobId;
  }
  
  public function getArchiveJobId()
  {
    return $this->archiveJobId;
  }
}


class_alias(RetryPortabilityArchiveResponse::class, 'Google_Service_DataPortability_RetryPortabilityArchiveResponse');
