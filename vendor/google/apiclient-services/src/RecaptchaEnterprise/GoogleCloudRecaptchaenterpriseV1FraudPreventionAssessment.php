<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1FraudPreventionAssessment extends \Google\Collection
{
  protected $collection_key = 'riskReasons';
  protected $behavioralTrustVerdictType = GoogleCloudRecaptchaenterpriseV1FraudPreventionAssessmentBehavioralTrustVerdict::class;
  protected $behavioralTrustVerdictDataType = '';
  protected $cardTestingVerdictType = GoogleCloudRecaptchaenterpriseV1FraudPreventionAssessmentCardTestingVerdict::class;
  protected $cardTestingVerdictDataType = '';
  protected $riskReasonsType = GoogleCloudRecaptchaenterpriseV1FraudPreventionAssessmentRiskReason::class;
  protected $riskReasonsDataType = 'array';
  protected $stolenInstrumentVerdictType = GoogleCloudRecaptchaenterpriseV1FraudPreventionAssessmentStolenInstrumentVerdict::class;
  protected $stolenInstrumentVerdictDataType = '';
  
  public $transactionRisk;

  
  public function setBehavioralTrustVerdict(GoogleCloudRecaptchaenterpriseV1FraudPreventionAssessmentBehavioralTrustVerdict $behavioralTrustVerdict)
  {
    $this->behavioralTrustVerdict = $behavioralTrustVerdict;
  }
  
  public function getBehavioralTrustVerdict()
  {
    return $this->behavioralTrustVerdict;
  }
  
  public function setCardTestingVerdict(GoogleCloudRecaptchaenterpriseV1FraudPreventionAssessmentCardTestingVerdict $cardTestingVerdict)
  {
    $this->cardTestingVerdict = $cardTestingVerdict;
  }
  
  public function getCardTestingVerdict()
  {
    return $this->cardTestingVerdict;
  }
  
  public function setRiskReasons($riskReasons)
  {
    $this->riskReasons = $riskReasons;
  }
  
  public function getRiskReasons()
  {
    return $this->riskReasons;
  }
  
  public function setStolenInstrumentVerdict(GoogleCloudRecaptchaenterpriseV1FraudPreventionAssessmentStolenInstrumentVerdict $stolenInstrumentVerdict)
  {
    $this->stolenInstrumentVerdict = $stolenInstrumentVerdict;
  }
  
  public function getStolenInstrumentVerdict()
  {
    return $this->stolenInstrumentVerdict;
  }
  
  public function setTransactionRisk($transactionRisk)
  {
    $this->transactionRisk = $transactionRisk;
  }
  
  public function getTransactionRisk()
  {
    return $this->transactionRisk;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1FraudPreventionAssessment::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1FraudPreventionAssessment');
