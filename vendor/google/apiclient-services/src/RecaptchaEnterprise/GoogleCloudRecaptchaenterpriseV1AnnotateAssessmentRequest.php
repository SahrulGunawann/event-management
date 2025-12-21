<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1AnnotateAssessmentRequest extends \Google\Collection
{
  
  public const ANNOTATION_ANNOTATION_UNSPECIFIED = 'ANNOTATION_UNSPECIFIED';
  
  public const ANNOTATION_LEGITIMATE = 'LEGITIMATE';
  
  public const ANNOTATION_FRAUDULENT = 'FRAUDULENT';
  
  public const ANNOTATION_PASSWORD_CORRECT = 'PASSWORD_CORRECT';
  
  public const ANNOTATION_PASSWORD_INCORRECT = 'PASSWORD_INCORRECT';
  protected $collection_key = 'reasons';
  
  public $accountId;
  
  public $annotation;
  
  public $hashedAccountId;
  protected $phoneAuthenticationEventType = GoogleCloudRecaptchaenterpriseV1PhoneAuthenticationEvent::class;
  protected $phoneAuthenticationEventDataType = '';
  
  public $reasons;
  protected $transactionEventType = GoogleCloudRecaptchaenterpriseV1TransactionEvent::class;
  protected $transactionEventDataType = '';

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setAnnotation($annotation)
  {
    $this->annotation = $annotation;
  }
  
  public function getAnnotation()
  {
    return $this->annotation;
  }
  
  public function setHashedAccountId($hashedAccountId)
  {
    $this->hashedAccountId = $hashedAccountId;
  }
  
  public function getHashedAccountId()
  {
    return $this->hashedAccountId;
  }
  
  public function setPhoneAuthenticationEvent(GoogleCloudRecaptchaenterpriseV1PhoneAuthenticationEvent $phoneAuthenticationEvent)
  {
    $this->phoneAuthenticationEvent = $phoneAuthenticationEvent;
  }
  
  public function getPhoneAuthenticationEvent()
  {
    return $this->phoneAuthenticationEvent;
  }
  
  public function setReasons($reasons)
  {
    $this->reasons = $reasons;
  }
  
  public function getReasons()
  {
    return $this->reasons;
  }
  
  public function setTransactionEvent(GoogleCloudRecaptchaenterpriseV1TransactionEvent $transactionEvent)
  {
    $this->transactionEvent = $transactionEvent;
  }
  
  public function getTransactionEvent()
  {
    return $this->transactionEvent;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1AnnotateAssessmentRequest::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1AnnotateAssessmentRequest');
