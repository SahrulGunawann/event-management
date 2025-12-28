<?php


namespace Google\Service\PostmasterTools;

class DeliveryError extends \Google\Model
{
  
  public const ERROR_CLASS_DELIVERY_ERROR_CLASS_UNSPECIFIED = 'DELIVERY_ERROR_CLASS_UNSPECIFIED';
  
  public const ERROR_CLASS_PERMANENT_ERROR = 'PERMANENT_ERROR';
  
  public const ERROR_CLASS_TEMPORARY_ERROR = 'TEMPORARY_ERROR';
  
  public const ERROR_TYPE_DELIVERY_ERROR_TYPE_UNSPECIFIED = 'DELIVERY_ERROR_TYPE_UNSPECIFIED';
  
  public const ERROR_TYPE_RATE_LIMIT_EXCEEDED = 'RATE_LIMIT_EXCEEDED';
  
  public const ERROR_TYPE_SUSPECTED_SPAM = 'SUSPECTED_SPAM';
  
  public const ERROR_TYPE_CONTENT_SPAMMY = 'CONTENT_SPAMMY';
  
  public const ERROR_TYPE_BAD_ATTACHMENT = 'BAD_ATTACHMENT';
  
  public const ERROR_TYPE_BAD_DMARC_POLICY = 'BAD_DMARC_POLICY';
  
  public const ERROR_TYPE_LOW_IP_REPUTATION = 'LOW_IP_REPUTATION';
  
  public const ERROR_TYPE_LOW_DOMAIN_REPUTATION = 'LOW_DOMAIN_REPUTATION';
  
  public const ERROR_TYPE_IP_IN_RBL = 'IP_IN_RBL';
  
  public const ERROR_TYPE_DOMAIN_IN_RBL = 'DOMAIN_IN_RBL';
  
  public const ERROR_TYPE_BAD_PTR_RECORD = 'BAD_PTR_RECORD';
  
  public $errorClass;
  
  public $errorRatio;
  
  public $errorType;

  
  public function setErrorClass($errorClass)
  {
    $this->errorClass = $errorClass;
  }
  
  public function getErrorClass()
  {
    return $this->errorClass;
  }
  public function setErrorRatio($errorRatio)
  {
    $this->errorRatio = $errorRatio;
  }
  public function getErrorRatio()
  {
    return $this->errorRatio;
  }
  
  public function setErrorType($errorType)
  {
    $this->errorType = $errorType;
  }
  
  public function getErrorType()
  {
    return $this->errorType;
  }
}


class_alias(DeliveryError::class, 'Google_Service_PostmasterTools_DeliveryError');
