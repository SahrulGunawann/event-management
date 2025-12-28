<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1DiscountComponent extends \Google\Model
{
  
  public const DISCOUNT_TYPE_DISCOUNT_TYPE_UNSPECIFIED = 'DISCOUNT_TYPE_UNSPECIFIED';
  
  public const DISCOUNT_TYPE_REGIONAL_DISCOUNT = 'REGIONAL_DISCOUNT';
  
  public const DISCOUNT_TYPE_PROMOTIONAL_DISCOUNT = 'PROMOTIONAL_DISCOUNT';
  
  public const DISCOUNT_TYPE_SALES_DISCOUNT = 'SALES_DISCOUNT';
  
  public const DISCOUNT_TYPE_RESELLER_MARGIN = 'RESELLER_MARGIN';
  
  public const DISCOUNT_TYPE_DEAL_CODE = 'DEAL_CODE';
  protected $discountAbsoluteType = GoogleTypeMoney::class;
  protected $discountAbsoluteDataType = '';
  
  public $discountPercentage;
  
  public $discountType;

  
  public function setDiscountAbsolute(GoogleTypeMoney $discountAbsolute)
  {
    $this->discountAbsolute = $discountAbsolute;
  }
  
  public function getDiscountAbsolute()
  {
    return $this->discountAbsolute;
  }
  public function setDiscountPercentage($discountPercentage)
  {
    $this->discountPercentage = $discountPercentage;
  }
  public function getDiscountPercentage()
  {
    return $this->discountPercentage;
  }
  
  public function setDiscountType($discountType)
  {
    $this->discountType = $discountType;
  }
  
  public function getDiscountType()
  {
    return $this->discountType;
  }
}


class_alias(GoogleCloudChannelV1DiscountComponent::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1DiscountComponent');
