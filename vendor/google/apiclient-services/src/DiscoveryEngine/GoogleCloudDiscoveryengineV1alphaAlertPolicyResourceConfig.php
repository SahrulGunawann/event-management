<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaAlertPolicyResourceConfig extends \Google\Collection
{
  protected $collection_key = 'contactDetails';
  protected $alertEnrollmentsType = GoogleCloudDiscoveryengineV1alphaAlertPolicyResourceConfigAlertEnrollment::class;
  protected $alertEnrollmentsDataType = 'array';
  
  public $alertPolicy;
  protected $contactDetailsType = GoogleCloudDiscoveryengineV1alphaContactDetails::class;
  protected $contactDetailsDataType = 'array';
  
  public $languageCode;

  
  public function setAlertEnrollments($alertEnrollments)
  {
    $this->alertEnrollments = $alertEnrollments;
  }
  
  public function getAlertEnrollments()
  {
    return $this->alertEnrollments;
  }
  
  public function setAlertPolicy($alertPolicy)
  {
    $this->alertPolicy = $alertPolicy;
  }
  
  public function getAlertPolicy()
  {
    return $this->alertPolicy;
  }
  
  public function setContactDetails($contactDetails)
  {
    $this->contactDetails = $contactDetails;
  }
  
  public function getContactDetails()
  {
    return $this->contactDetails;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaAlertPolicyResourceConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaAlertPolicyResourceConfig');
