<?php


namespace Google\Service\ChecksService;

class GoogleChecksReportV1alphaDataTypeEndpointEvidence extends \Google\Collection
{
  
  public const EXFILTRATED_DATA_TYPE_EXFILTRATED_DATA_TYPE_UNSPECIFIED = 'EXFILTRATED_DATA_TYPE_UNSPECIFIED';
  
  public const EXFILTRATED_DATA_TYPE_EXFILTRATED_DATA_TYPE_PHONE_NUMBER = 'EXFILTRATED_DATA_TYPE_PHONE_NUMBER';
  
  public const EXFILTRATED_DATA_TYPE_EXFILTRATED_DATA_TYPE_PRECISE_LOCATION = 'EXFILTRATED_DATA_TYPE_PRECISE_LOCATION';
  
  public const EXFILTRATED_DATA_TYPE_EXFILTRATED_DATA_TYPE_CONTACT_NAME = 'EXFILTRATED_DATA_TYPE_CONTACT_NAME';
  
  public const EXFILTRATED_DATA_TYPE_EXFILTRATED_DATA_TYPE_CONTACT_EMAIL = 'EXFILTRATED_DATA_TYPE_CONTACT_EMAIL';
  
  public const EXFILTRATED_DATA_TYPE_EXFILTRATED_DATA_TYPE_CONTACT_PHONE_NUMBER = 'EXFILTRATED_DATA_TYPE_CONTACT_PHONE_NUMBER';
  
  public const EXFILTRATED_DATA_TYPE_EXFILTRATED_DATA_TYPE_INCOMING_TEXT_NUMBER = 'EXFILTRATED_DATA_TYPE_INCOMING_TEXT_NUMBER';
  
  public const EXFILTRATED_DATA_TYPE_EXFILTRATED_DATA_TYPE_INCOMING_TEXT_MESSAGE = 'EXFILTRATED_DATA_TYPE_INCOMING_TEXT_MESSAGE';
  
  public const EXFILTRATED_DATA_TYPE_EXFILTRATED_DATA_TYPE_OUTGOING_TEXT_NUMBER = 'EXFILTRATED_DATA_TYPE_OUTGOING_TEXT_NUMBER';
  
  public const EXFILTRATED_DATA_TYPE_EXFILTRATED_DATA_TYPE_OUTGOING_TEXT_MESSAGE = 'EXFILTRATED_DATA_TYPE_OUTGOING_TEXT_MESSAGE';
  
  public const EXFILTRATED_DATA_TYPE_EXFILTRATED_DATA_TYPE_ADVERTISING_ID = 'EXFILTRATED_DATA_TYPE_ADVERTISING_ID';
  
  public const EXFILTRATED_DATA_TYPE_EXFILTRATED_DATA_TYPE_ANDROID_ID = 'EXFILTRATED_DATA_TYPE_ANDROID_ID';
  
  public const EXFILTRATED_DATA_TYPE_EXFILTRATED_DATA_TYPE_IMEI = 'EXFILTRATED_DATA_TYPE_IMEI';
  
  public const EXFILTRATED_DATA_TYPE_EXFILTRATED_DATA_TYPE_IMSI = 'EXFILTRATED_DATA_TYPE_IMSI';
  
  public const EXFILTRATED_DATA_TYPE_EXFILTRATED_DATA_TYPE_SIM_SERIAL_NUMBER = 'EXFILTRATED_DATA_TYPE_SIM_SERIAL_NUMBER';
  
  public const EXFILTRATED_DATA_TYPE_EXFILTRATED_DATA_TYPE_SSID = 'EXFILTRATED_DATA_TYPE_SSID';
  
  public const EXFILTRATED_DATA_TYPE_EXFILTRATED_DATA_TYPE_ACCOUNT = 'EXFILTRATED_DATA_TYPE_ACCOUNT';
  
  public const EXFILTRATED_DATA_TYPE_EXFILTRATED_DATA_TYPE_EXTERNAL_ACCOUNT = 'EXFILTRATED_DATA_TYPE_EXTERNAL_ACCOUNT';
  
  public const EXFILTRATED_DATA_TYPE_EXFILTRATED_DATA_TYPE_INSTALLED_PACKAGES = 'EXFILTRATED_DATA_TYPE_INSTALLED_PACKAGES';
  protected $collection_key = 'endpointDetails';
  protected $attributedSdksType = GoogleChecksReportV1alphaDataTypeEndpointEvidenceAttributedSdk::class;
  protected $attributedSdksDataType = 'array';
  protected $endpointDetailsType = GoogleChecksReportV1alphaDataTypeEndpointEvidenceEndpointDetails::class;
  protected $endpointDetailsDataType = 'array';
  
  public $exfiltratedDataType;

  
  public function setAttributedSdks($attributedSdks)
  {
    $this->attributedSdks = $attributedSdks;
  }
  
  public function getAttributedSdks()
  {
    return $this->attributedSdks;
  }
  
  public function setEndpointDetails($endpointDetails)
  {
    $this->endpointDetails = $endpointDetails;
  }
  
  public function getEndpointDetails()
  {
    return $this->endpointDetails;
  }
  
  public function setExfiltratedDataType($exfiltratedDataType)
  {
    $this->exfiltratedDataType = $exfiltratedDataType;
  }
  
  public function getExfiltratedDataType()
  {
    return $this->exfiltratedDataType;
  }
}


class_alias(GoogleChecksReportV1alphaDataTypeEndpointEvidence::class, 'Google_Service_ChecksService_GoogleChecksReportV1alphaDataTypeEndpointEvidence');
