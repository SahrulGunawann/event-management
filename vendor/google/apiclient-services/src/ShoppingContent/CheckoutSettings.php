<?php


namespace Google\Service\ShoppingContent;

class CheckoutSettings extends \Google\Model
{
  
  public const EFFECTIVE_ENROLLMENT_STATE_CHECKOUT_ON_MERCHANT_ENROLLMENT_STATE_UNSPECIFIED = 'CHECKOUT_ON_MERCHANT_ENROLLMENT_STATE_UNSPECIFIED';
  
  public const EFFECTIVE_ENROLLMENT_STATE_INACTIVE = 'INACTIVE';
  
  public const EFFECTIVE_ENROLLMENT_STATE_ENROLLED = 'ENROLLED';
  
  public const EFFECTIVE_ENROLLMENT_STATE_OPT_OUT = 'OPT_OUT';
  
  public const EFFECTIVE_REVIEW_STATE_CHECKOUT_ON_MERCHANT_REVIEW_STATE_UNSPECIFIED = 'CHECKOUT_ON_MERCHANT_REVIEW_STATE_UNSPECIFIED';
  
  public const EFFECTIVE_REVIEW_STATE_IN_REVIEW = 'IN_REVIEW';
  
  public const EFFECTIVE_REVIEW_STATE_APPROVED = 'APPROVED';
  
  public const EFFECTIVE_REVIEW_STATE_DISAPPROVED = 'DISAPPROVED';
  
  public const ENROLLMENT_STATE_CHECKOUT_ON_MERCHANT_ENROLLMENT_STATE_UNSPECIFIED = 'CHECKOUT_ON_MERCHANT_ENROLLMENT_STATE_UNSPECIFIED';
  
  public const ENROLLMENT_STATE_INACTIVE = 'INACTIVE';
  
  public const ENROLLMENT_STATE_ENROLLED = 'ENROLLED';
  
  public const ENROLLMENT_STATE_OPT_OUT = 'OPT_OUT';
  
  public const REVIEW_STATE_CHECKOUT_ON_MERCHANT_REVIEW_STATE_UNSPECIFIED = 'CHECKOUT_ON_MERCHANT_REVIEW_STATE_UNSPECIFIED';
  
  public const REVIEW_STATE_IN_REVIEW = 'IN_REVIEW';
  
  public const REVIEW_STATE_APPROVED = 'APPROVED';
  
  public const REVIEW_STATE_DISAPPROVED = 'DISAPPROVED';
  
  public $effectiveEnrollmentState;
  
  public $effectiveReviewState;
  protected $effectiveUriSettingsType = UrlSettings::class;
  protected $effectiveUriSettingsDataType = '';
  
  public $enrollmentState;
  
  public $merchantId;
  
  public $reviewState;
  protected $uriSettingsType = UrlSettings::class;
  protected $uriSettingsDataType = '';

  
  public function setEffectiveEnrollmentState($effectiveEnrollmentState)
  {
    $this->effectiveEnrollmentState = $effectiveEnrollmentState;
  }
  
  public function getEffectiveEnrollmentState()
  {
    return $this->effectiveEnrollmentState;
  }
  
  public function setEffectiveReviewState($effectiveReviewState)
  {
    $this->effectiveReviewState = $effectiveReviewState;
  }
  
  public function getEffectiveReviewState()
  {
    return $this->effectiveReviewState;
  }
  
  public function setEffectiveUriSettings(UrlSettings $effectiveUriSettings)
  {
    $this->effectiveUriSettings = $effectiveUriSettings;
  }
  
  public function getEffectiveUriSettings()
  {
    return $this->effectiveUriSettings;
  }
  
  public function setEnrollmentState($enrollmentState)
  {
    $this->enrollmentState = $enrollmentState;
  }
  
  public function getEnrollmentState()
  {
    return $this->enrollmentState;
  }
  
  public function setMerchantId($merchantId)
  {
    $this->merchantId = $merchantId;
  }
  
  public function getMerchantId()
  {
    return $this->merchantId;
  }
  
  public function setReviewState($reviewState)
  {
    $this->reviewState = $reviewState;
  }
  
  public function getReviewState()
  {
    return $this->reviewState;
  }
  
  public function setUriSettings(UrlSettings $uriSettings)
  {
    $this->uriSettings = $uriSettings;
  }
  
  public function getUriSettings()
  {
    return $this->uriSettings;
  }
}


class_alias(CheckoutSettings::class, 'Google_Service_ShoppingContent_CheckoutSettings');
