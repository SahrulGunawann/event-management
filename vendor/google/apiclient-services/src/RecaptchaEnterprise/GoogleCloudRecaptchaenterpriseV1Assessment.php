<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1Assessment extends \Google\Model
{
  protected $accountDefenderAssessmentType = GoogleCloudRecaptchaenterpriseV1AccountDefenderAssessment::class;
  protected $accountDefenderAssessmentDataType = '';
  protected $accountVerificationType = GoogleCloudRecaptchaenterpriseV1AccountVerificationInfo::class;
  protected $accountVerificationDataType = '';
  protected $assessmentEnvironmentType = GoogleCloudRecaptchaenterpriseV1AssessmentEnvironment::class;
  protected $assessmentEnvironmentDataType = '';
  protected $eventType = GoogleCloudRecaptchaenterpriseV1Event::class;
  protected $eventDataType = '';
  protected $firewallPolicyAssessmentType = GoogleCloudRecaptchaenterpriseV1FirewallPolicyAssessment::class;
  protected $firewallPolicyAssessmentDataType = '';
  protected $fraudPreventionAssessmentType = GoogleCloudRecaptchaenterpriseV1FraudPreventionAssessment::class;
  protected $fraudPreventionAssessmentDataType = '';
  protected $fraudSignalsType = GoogleCloudRecaptchaenterpriseV1FraudSignals::class;
  protected $fraudSignalsDataType = '';
  
  public $name;
  protected $phoneFraudAssessmentType = GoogleCloudRecaptchaenterpriseV1PhoneFraudAssessment::class;
  protected $phoneFraudAssessmentDataType = '';
  protected $privatePasswordLeakVerificationType = GoogleCloudRecaptchaenterpriseV1PrivatePasswordLeakVerification::class;
  protected $privatePasswordLeakVerificationDataType = '';
  protected $riskAnalysisType = GoogleCloudRecaptchaenterpriseV1RiskAnalysis::class;
  protected $riskAnalysisDataType = '';
  protected $tokenPropertiesType = GoogleCloudRecaptchaenterpriseV1TokenProperties::class;
  protected $tokenPropertiesDataType = '';

  
  public function setAccountDefenderAssessment(GoogleCloudRecaptchaenterpriseV1AccountDefenderAssessment $accountDefenderAssessment)
  {
    $this->accountDefenderAssessment = $accountDefenderAssessment;
  }
  
  public function getAccountDefenderAssessment()
  {
    return $this->accountDefenderAssessment;
  }
  
  public function setAccountVerification(GoogleCloudRecaptchaenterpriseV1AccountVerificationInfo $accountVerification)
  {
    $this->accountVerification = $accountVerification;
  }
  
  public function getAccountVerification()
  {
    return $this->accountVerification;
  }
  
  public function setAssessmentEnvironment(GoogleCloudRecaptchaenterpriseV1AssessmentEnvironment $assessmentEnvironment)
  {
    $this->assessmentEnvironment = $assessmentEnvironment;
  }
  
  public function getAssessmentEnvironment()
  {
    return $this->assessmentEnvironment;
  }
  
  public function setEvent(GoogleCloudRecaptchaenterpriseV1Event $event)
  {
    $this->event = $event;
  }
  
  public function getEvent()
  {
    return $this->event;
  }
  
  public function setFirewallPolicyAssessment(GoogleCloudRecaptchaenterpriseV1FirewallPolicyAssessment $firewallPolicyAssessment)
  {
    $this->firewallPolicyAssessment = $firewallPolicyAssessment;
  }
  
  public function getFirewallPolicyAssessment()
  {
    return $this->firewallPolicyAssessment;
  }
  
  public function setFraudPreventionAssessment(GoogleCloudRecaptchaenterpriseV1FraudPreventionAssessment $fraudPreventionAssessment)
  {
    $this->fraudPreventionAssessment = $fraudPreventionAssessment;
  }
  
  public function getFraudPreventionAssessment()
  {
    return $this->fraudPreventionAssessment;
  }
  
  public function setFraudSignals(GoogleCloudRecaptchaenterpriseV1FraudSignals $fraudSignals)
  {
    $this->fraudSignals = $fraudSignals;
  }
  
  public function getFraudSignals()
  {
    return $this->fraudSignals;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPhoneFraudAssessment(GoogleCloudRecaptchaenterpriseV1PhoneFraudAssessment $phoneFraudAssessment)
  {
    $this->phoneFraudAssessment = $phoneFraudAssessment;
  }
  
  public function getPhoneFraudAssessment()
  {
    return $this->phoneFraudAssessment;
  }
  
  public function setPrivatePasswordLeakVerification(GoogleCloudRecaptchaenterpriseV1PrivatePasswordLeakVerification $privatePasswordLeakVerification)
  {
    $this->privatePasswordLeakVerification = $privatePasswordLeakVerification;
  }
  
  public function getPrivatePasswordLeakVerification()
  {
    return $this->privatePasswordLeakVerification;
  }
  
  public function setRiskAnalysis(GoogleCloudRecaptchaenterpriseV1RiskAnalysis $riskAnalysis)
  {
    $this->riskAnalysis = $riskAnalysis;
  }
  
  public function getRiskAnalysis()
  {
    return $this->riskAnalysis;
  }
  
  public function setTokenProperties(GoogleCloudRecaptchaenterpriseV1TokenProperties $tokenProperties)
  {
    $this->tokenProperties = $tokenProperties;
  }
  
  public function getTokenProperties()
  {
    return $this->tokenProperties;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1Assessment::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1Assessment');
