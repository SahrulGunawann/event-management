<?php


namespace Google\Service\CloudIdentity;

class GoogleAppsCloudidentityDevicesV1EndpointVerificationSpecificAttributes extends \Google\Collection
{
  protected $collection_key = 'certificateAttributes';
  
  public $additionalSignals;
  protected $browserAttributesType = GoogleAppsCloudidentityDevicesV1BrowserAttributes::class;
  protected $browserAttributesDataType = 'array';
  protected $certificateAttributesType = GoogleAppsCloudidentityDevicesV1CertificateAttributes::class;
  protected $certificateAttributesDataType = 'array';

  
  public function setAdditionalSignals($additionalSignals)
  {
    $this->additionalSignals = $additionalSignals;
  }
  
  public function getAdditionalSignals()
  {
    return $this->additionalSignals;
  }
  
  public function setBrowserAttributes($browserAttributes)
  {
    $this->browserAttributes = $browserAttributes;
  }
  
  public function getBrowserAttributes()
  {
    return $this->browserAttributes;
  }
  
  public function setCertificateAttributes($certificateAttributes)
  {
    $this->certificateAttributes = $certificateAttributes;
  }
  
  public function getCertificateAttributes()
  {
    return $this->certificateAttributes;
  }
}


class_alias(GoogleAppsCloudidentityDevicesV1EndpointVerificationSpecificAttributes::class, 'Google_Service_CloudIdentity_GoogleAppsCloudidentityDevicesV1EndpointVerificationSpecificAttributes');
