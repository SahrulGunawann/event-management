<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1TransactionEvent extends \Google\Model
{
  
  public const EVENT_TYPE_TRANSACTION_EVENT_TYPE_UNSPECIFIED = 'TRANSACTION_EVENT_TYPE_UNSPECIFIED';
  
  public const EVENT_TYPE_MERCHANT_APPROVE = 'MERCHANT_APPROVE';
  
  public const EVENT_TYPE_MERCHANT_DENY = 'MERCHANT_DENY';
  
  public const EVENT_TYPE_MANUAL_REVIEW = 'MANUAL_REVIEW';
  
  public const EVENT_TYPE_AUTHORIZATION = 'AUTHORIZATION';
  
  public const EVENT_TYPE_AUTHORIZATION_DECLINE = 'AUTHORIZATION_DECLINE';
  
  public const EVENT_TYPE_PAYMENT_CAPTURE = 'PAYMENT_CAPTURE';
  
  public const EVENT_TYPE_PAYMENT_CAPTURE_DECLINE = 'PAYMENT_CAPTURE_DECLINE';
  
  public const EVENT_TYPE_CANCEL = 'CANCEL';
  
  public const EVENT_TYPE_CHARGEBACK_INQUIRY = 'CHARGEBACK_INQUIRY';
  
  public const EVENT_TYPE_CHARGEBACK_ALERT = 'CHARGEBACK_ALERT';
  
  public const EVENT_TYPE_FRAUD_NOTIFICATION = 'FRAUD_NOTIFICATION';
  
  public const EVENT_TYPE_CHARGEBACK = 'CHARGEBACK';
  
  public const EVENT_TYPE_CHARGEBACK_REPRESENTMENT = 'CHARGEBACK_REPRESENTMENT';
  
  public const EVENT_TYPE_CHARGEBACK_REVERSE = 'CHARGEBACK_REVERSE';
  
  public const EVENT_TYPE_REFUND_REQUEST = 'REFUND_REQUEST';
  
  public const EVENT_TYPE_REFUND_DECLINE = 'REFUND_DECLINE';
  
  public const EVENT_TYPE_REFUND = 'REFUND';
  
  public const EVENT_TYPE_REFUND_REVERSE = 'REFUND_REVERSE';
  
  public $eventTime;
  
  public $eventType;
  
  public $reason;
  
  public $value;

  
  public function setEventTime($eventTime)
  {
    $this->eventTime = $eventTime;
  }
  
  public function getEventTime()
  {
    return $this->eventTime;
  }
  
  public function setEventType($eventType)
  {
    $this->eventType = $eventType;
  }
  
  public function getEventType()
  {
    return $this->eventType;
  }
  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
  public function setValue($value)
  {
    $this->value = $value;
  }
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1TransactionEvent::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1TransactionEvent');
