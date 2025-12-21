<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AlertPolicyResourceConfig extends \Google\Collection
{
  protected $collection_key = 'contactDetails';
  protected $alertEnrollmentsType = GoogleCloudDiscoveryengineV1AlertPolicyResourceConfigAlertEnrollment::class;
  protected $alertEnrollmentsDataType = 'array';
  
  public $alertPolicy;
  protected $contactDetailsType = GoogleCloudDiscoveryengineV1ContactDetails::class;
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


class_alias(GoogleCloudDiscoveryengineV1AlertPolicyResourceConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AlertPolicyResourceConfig');
