<?php


namespace Google\Service\ChromePolicy;

class GoogleChromePolicyVersionsV1DefineCertificateRequest extends \Google\Collection
{
  protected $collection_key = 'settings';
  
  public $ceritificateName;
  
  public $certificate;
  protected $settingsType = GoogleChromePolicyVersionsV1NetworkSetting::class;
  protected $settingsDataType = 'array';
  
  public $targetResource;

  
  public function setCeritificateName($ceritificateName)
  {
    $this->ceritificateName = $ceritificateName;
  }
  
  public function getCeritificateName()
  {
    return $this->ceritificateName;
  }
  
  public function setCertificate($certificate)
  {
    $this->certificate = $certificate;
  }
  
  public function getCertificate()
  {
    return $this->certificate;
  }
  
  public function setSettings($settings)
  {
    $this->settings = $settings;
  }
  
  public function getSettings()
  {
    return $this->settings;
  }
  
  public function setTargetResource($targetResource)
  {
    $this->targetResource = $targetResource;
  }
  
  public function getTargetResource()
  {
    return $this->targetResource;
  }
}


class_alias(GoogleChromePolicyVersionsV1DefineCertificateRequest::class, 'Google_Service_ChromePolicy_GoogleChromePolicyVersionsV1DefineCertificateRequest');
