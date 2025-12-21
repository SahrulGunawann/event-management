<?php


namespace Google\Service\CloudSearch;

class AbuseReportingConfig extends \Google\Model
{
  
  public $recordingAllowed;
  
  public $writtenUgcAllowed;

  
  public function setRecordingAllowed($recordingAllowed)
  {
    $this->recordingAllowed = $recordingAllowed;
  }
  
  public function getRecordingAllowed()
  {
    return $this->recordingAllowed;
  }
  
  public function setWrittenUgcAllowed($writtenUgcAllowed)
  {
    $this->writtenUgcAllowed = $writtenUgcAllowed;
  }
  
  public function getWrittenUgcAllowed()
  {
    return $this->writtenUgcAllowed;
  }
}


class_alias(AbuseReportingConfig::class, 'Google_Service_CloudSearch_AbuseReportingConfig');
