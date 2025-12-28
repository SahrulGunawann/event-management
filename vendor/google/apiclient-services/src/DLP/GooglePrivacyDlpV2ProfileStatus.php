<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2ProfileStatus extends \Google\Model
{
  protected $statusType = GoogleRpcStatus::class;
  protected $statusDataType = '';
  
  public $timestamp;

  
  public function setStatus(GoogleRpcStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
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


class_alias(GooglePrivacyDlpV2ProfileStatus::class, 'Google_Service_DLP_GooglePrivacyDlpV2ProfileStatus');
