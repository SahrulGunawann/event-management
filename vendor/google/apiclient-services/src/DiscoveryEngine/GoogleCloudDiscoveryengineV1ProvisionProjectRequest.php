<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1ProvisionProjectRequest extends \Google\Model
{
  
  public $acceptDataUseTerms;
  
  public $dataUseTermsVersion;
  protected $saasParamsType = GoogleCloudDiscoveryengineV1ProvisionProjectRequestSaasParams::class;
  protected $saasParamsDataType = '';

  
  public function setAcceptDataUseTerms($acceptDataUseTerms)
  {
    $this->acceptDataUseTerms = $acceptDataUseTerms;
  }
  
  public function getAcceptDataUseTerms()
  {
    return $this->acceptDataUseTerms;
  }
  
  public function setDataUseTermsVersion($dataUseTermsVersion)
  {
    $this->dataUseTermsVersion = $dataUseTermsVersion;
  }
  
  public function getDataUseTermsVersion()
  {
    return $this->dataUseTermsVersion;
  }
  
  public function setSaasParams(GoogleCloudDiscoveryengineV1ProvisionProjectRequestSaasParams $saasParams)
  {
    $this->saasParams = $saasParams;
  }
  
  public function getSaasParams()
  {
    return $this->saasParams;
  }
}


class_alias(GoogleCloudDiscoveryengineV1ProvisionProjectRequest::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1ProvisionProjectRequest');
