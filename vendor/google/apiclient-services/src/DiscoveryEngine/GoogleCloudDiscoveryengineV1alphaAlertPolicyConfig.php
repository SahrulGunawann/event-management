<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaAlertPolicyConfig extends \Google\Collection
{
  protected $collection_key = 'alertEnrollments';
  protected $alertEnrollmentsType = GoogleCloudDiscoveryengineV1alphaAlertPolicyConfigAlertEnrollment::class;
  protected $alertEnrollmentsDataType = 'array';
  
  public $alertPolicyName;

  
  public function setAlertEnrollments($alertEnrollments)
  {
    $this->alertEnrollments = $alertEnrollments;
  }
  
  public function getAlertEnrollments()
  {
    return $this->alertEnrollments;
  }
  
  public function setAlertPolicyName($alertPolicyName)
  {
    $this->alertPolicyName = $alertPolicyName;
  }
  
  public function getAlertPolicyName()
  {
    return $this->alertPolicyName;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaAlertPolicyConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaAlertPolicyConfig');
