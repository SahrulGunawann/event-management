<?php


namespace Google\Service\AlertCenter;

class AbuseDetected extends \Google\Model
{
  
  public const VARIATION_TYPE_ABUSE_DETECTED_VARIATION_TYPE_UNSPECIFIED = 'ABUSE_DETECTED_VARIATION_TYPE_UNSPECIFIED';
  
  public const VARIATION_TYPE_DRIVE_ABUSIVE_CONTENT = 'DRIVE_ABUSIVE_CONTENT';
  
  public const VARIATION_TYPE_LIMITED_DISABLE = 'LIMITED_DISABLE';
  protected $additionalDetailsType = EntityList::class;
  protected $additionalDetailsDataType = '';
  
  public $product;
  
  public $subAlertId;
  
  public $variationType;

  
  public function setAdditionalDetails(EntityList $additionalDetails)
  {
    $this->additionalDetails = $additionalDetails;
  }
  
  public function getAdditionalDetails()
  {
    return $this->additionalDetails;
  }
  
  public function setProduct($product)
  {
    $this->product = $product;
  }
  
  public function getProduct()
  {
    return $this->product;
  }
  
  public function setSubAlertId($subAlertId)
  {
    $this->subAlertId = $subAlertId;
  }
  
  public function getSubAlertId()
  {
    return $this->subAlertId;
  }
  
  public function setVariationType($variationType)
  {
    $this->variationType = $variationType;
  }
  
  public function getVariationType()
  {
    return $this->variationType;
  }
}


class_alias(AbuseDetected::class, 'Google_Service_AlertCenter_AbuseDetected');
