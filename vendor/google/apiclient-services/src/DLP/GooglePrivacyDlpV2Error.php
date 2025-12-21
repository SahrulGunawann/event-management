<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2Error extends \Google\Collection
{
  
  public const EXTRA_INFO_ERROR_INFO_UNSPECIFIED = 'ERROR_INFO_UNSPECIFIED';
  
  public const EXTRA_INFO_IMAGE_SCAN_UNAVAILABLE_IN_REGION = 'IMAGE_SCAN_UNAVAILABLE_IN_REGION';
  
  public const EXTRA_INFO_FILE_STORE_CLUSTER_UNSUPPORTED = 'FILE_STORE_CLUSTER_UNSUPPORTED';
  protected $collection_key = 'timestamps';
  protected $detailsType = GoogleRpcStatus::class;
  protected $detailsDataType = '';
  
  public $extraInfo;
  
  public $timestamps;

  
  public function setDetails(GoogleRpcStatus $details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
  
  public function setExtraInfo($extraInfo)
  {
    $this->extraInfo = $extraInfo;
  }
  
  public function getExtraInfo()
  {
    return $this->extraInfo;
  }
  
  public function setTimestamps($timestamps)
  {
    $this->timestamps = $timestamps;
  }
  
  public function getTimestamps()
  {
    return $this->timestamps;
  }
}


class_alias(GooglePrivacyDlpV2Error::class, 'Google_Service_DLP_GooglePrivacyDlpV2Error');
