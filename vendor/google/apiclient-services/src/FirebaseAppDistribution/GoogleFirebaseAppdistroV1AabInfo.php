<?php


namespace Google\Service\FirebaseAppDistribution;

class GoogleFirebaseAppdistroV1AabInfo extends \Google\Model
{
  
  public const INTEGRATION_STATE_AAB_INTEGRATION_STATE_UNSPECIFIED = 'AAB_INTEGRATION_STATE_UNSPECIFIED';
  
  public const INTEGRATION_STATE_INTEGRATED = 'INTEGRATED';
  
  public const INTEGRATION_STATE_PLAY_ACCOUNT_NOT_LINKED = 'PLAY_ACCOUNT_NOT_LINKED';
  
  public const INTEGRATION_STATE_NO_APP_WITH_GIVEN_BUNDLE_ID_IN_PLAY_ACCOUNT = 'NO_APP_WITH_GIVEN_BUNDLE_ID_IN_PLAY_ACCOUNT';
  
  public const INTEGRATION_STATE_APP_NOT_PUBLISHED = 'APP_NOT_PUBLISHED';
  
  public const INTEGRATION_STATE_AAB_STATE_UNAVAILABLE = 'AAB_STATE_UNAVAILABLE';
  
  public const INTEGRATION_STATE_PLAY_IAS_TERMS_NOT_ACCEPTED = 'PLAY_IAS_TERMS_NOT_ACCEPTED';
  
  public $integrationState;
  
  public $name;
  protected $testCertificateType = GoogleFirebaseAppdistroV1TestCertificate::class;
  protected $testCertificateDataType = '';

  
  public function setIntegrationState($integrationState)
  {
    $this->integrationState = $integrationState;
  }
  
  public function getIntegrationState()
  {
    return $this->integrationState;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTestCertificate(GoogleFirebaseAppdistroV1TestCertificate $testCertificate)
  {
    $this->testCertificate = $testCertificate;
  }
  
  public function getTestCertificate()
  {
    return $this->testCertificate;
  }
}


class_alias(GoogleFirebaseAppdistroV1AabInfo::class, 'Google_Service_FirebaseAppDistribution_GoogleFirebaseAppdistroV1AabInfo');
