<?php


namespace Google\Service\BackupforGKE;

class TroubleshootingInfo extends \Google\Model
{
  
  public $stateReasonCode;
  
  public $stateReasonUri;

  
  public function setStateReasonCode($stateReasonCode)
  {
    $this->stateReasonCode = $stateReasonCode;
  }
  
  public function getStateReasonCode()
  {
    return $this->stateReasonCode;
  }
  
  public function setStateReasonUri($stateReasonUri)
  {
    $this->stateReasonUri = $stateReasonUri;
  }
  
  public function getStateReasonUri()
  {
    return $this->stateReasonUri;
  }
}


class_alias(TroubleshootingInfo::class, 'Google_Service_BackupforGKE_TroubleshootingInfo');
