<?php


namespace Google\Service\ShoppingContent;

class Promotion extends \Google\Collection
{
  
  public const COUPON_VALUE_TYPE_COUPON_VALUE_TYPE_UNSPECIFIED = 'COUPON_VALUE_TYPE_UNSPECIFIED';
  
  public const COUPON_VALUE_TYPE_MONEY_OFF = 'MONEY_OFF';
  
  public const COUPON_VALUE_TYPE_PERCENT_OFF = 'PERCENT_OFF';
  
  public const COUPON_VALUE_TYPE_BUY_M_GET_N_MONEY_OFF = 'BUY_M_GET_N_MONEY_OFF';
  
  public const COUPON_VALUE_TYPE_BUY_M_GET_N_PERCENT_OFF = 'BUY_M_GET_N_PERCENT_OFF';
  
  public const COUPON_VALUE_TYPE_BUY_M_GET_MONEY_OFF = 'BUY_M_GET_MONEY_OFF';
  
  public const COUPON_VALUE_TYPE_BUY_M_GET_PERCENT_OFF = 'BUY_M_GET_PERCENT_OFF';
  
  public const COUPON_VALUE_TYPE_FREE_GIFT = 'FREE_GIFT';
  
  public const COUPON_VALUE_TYPE_FREE_GIFT_WITH_VALUE = 'FREE_GIFT_WITH_VALUE';
  
  public const COUPON_VALUE_TYPE_FREE_GIFT_WITH_ITEM_ID = 'FREE_GIFT_WITH_ITEM_ID';
  
  public const COUPON_VALUE_TYPE_FREE_SHIPPING_STANDARD = 'FREE_SHIPPING_STANDARD';
  
  public const COUPON_VALUE_TYPE_FREE_SHIPPING_OVERNIGHT = 'FREE_SHIPPING_OVERNIGHT';
  
  public const COUPON_VALUE_TYPE_FREE_SHIPPING_TWO_DAY = 'FREE_SHIPPING_TWO_DAY';
  
  public const OFFER_TYPE_OFFER_TYPE_UNSPECIFIED = 'OFFER_TYPE_UNSPECIFIED';
  
  public const OFFER_TYPE_NO_CODE = 'NO_CODE';
  
  public const OFFER_TYPE_GENERIC_CODE = 'GENERIC_CODE';
  
  public const PRODUCT_APPLICABILITY_PRODUCT_APPLICABILITY_UNSPECIFIED = 'PRODUCT_APPLICABILITY_UNSPECIFIED';
  
  public const PRODUCT_APPLICABILITY_ALL_PRODUCTS = 'ALL_PRODUCTS';
  
  public const PRODUCT_APPLICABILITY_SPECIFIC_PRODUCTS = 'SPECIFIC_PRODUCTS';
  
  public const REDEMPTION_RESTRICTION_REDEMPTION_RESTRICTION_UNSPECIFIED = 'REDEMPTION_RESTRICTION_UNSPECIFIED';
  
  public const REDEMPTION_RESTRICTION_SUBSCRIBE_AND_SAVE = 'SUBSCRIBE_AND_SAVE';
  
  public const REDEMPTION_RESTRICTION_FIRST_ORDER = 'FIRST_ORDER';
  
  public const REDEMPTION_RESTRICTION_SIGN_UP_FOR_EMAIL = 'SIGN_UP_FOR_EMAIL';
  
  public const REDEMPTION_RESTRICTION_SIGN_UP_FOR_TEXT = 'SIGN_UP_FOR_TEXT';
  
  public const REDEMPTION_RESTRICTION_FORMS_OF_PAYMENT = 'FORMS_OF_PAYMENT';
  
  public const REDEMPTION_RESTRICTION_CUSTOM = 'CUSTOM';
  
  public const STORE_APPLICABILITY_STORE_APPLICABILITY_UNSPECIFIED = 'STORE_APPLICABILITY_UNSPECIFIED';
  
  public const STORE_APPLICABILITY_ALL_STORES = 'ALL_STORES';
  
  public const STORE_APPLICABILITY_SPECIFIC_STORES = 'SPECIFIC_STORES';
  protected $collection_key = 'storeCodeExclusion';
  
  public $brand;
  
  public $brandExclusion;
  
  public $contentLanguage;
  
  public $couponValueType;
  
  public $customRedemptionRestriction;
  
  public $freeGiftDescription;
  
  public $freeGiftItemId;
  protected $freeGiftValueType = PriceAmount::class;
  protected $freeGiftValueDataType = '';
  
  public $genericRedemptionCode;
  
  public $getThisQuantityDiscounted;
  
  public $id;
  
  public $itemGroupId;
  
  public $itemGroupIdExclusion;
  
  public $itemId;
  
  public $itemIdExclusion;
  
  public $limitQuantity;
  protected $limitValueType = PriceAmount::class;
  protected $limitValueDataType = '';
  
  public $longTitle;
  protected $maxDiscountAmountType = PriceAmount::class;
  protected $maxDiscountAmountDataType = '';
  protected $minimumPurchaseAmountType = PriceAmount::class;
  protected $minimumPurchaseAmountDataType = '';
  
  public $minimumPurchaseQuantity;
  protected $moneyBudgetType = PriceAmount::class;
  protected $moneyBudgetDataType = '';
  protected $moneyOffAmountType = PriceAmount::class;
  protected $moneyOffAmountDataType = '';
  
  public $offerType;
  
  public $orderLimit;
  
  public $percentOff;
  
  public $productApplicability;
  
  public $productType;
  
  public $productTypeExclusion;
  
  public $promotionDestinationIds;
  
  public $promotionDisplayDates;
  protected $promotionDisplayTimePeriodType = TimePeriod::class;
  protected $promotionDisplayTimePeriodDataType = '';
  
  public $promotionEffectiveDates;
  protected $promotionEffectiveTimePeriodType = TimePeriod::class;
  protected $promotionEffectiveTimePeriodDataType = '';
  
  public $promotionId;
  protected $promotionStatusType = PromotionPromotionStatus::class;
  protected $promotionStatusDataType = '';
  
  public $promotionUrl;
  
  public $redemptionChannel;
  
  public $redemptionRestriction;
  
  public $shippingServiceNames;
  
  public $storeApplicability;
  
  public $storeCode;
  
  public $storeCodeExclusion;
  
  public $targetCountry;

  
  public function setBrand($brand)
  {
    $this->brand = $brand;
  }
  
  public function getBrand()
  {
    return $this->brand;
  }
  
  public function setBrandExclusion($brandExclusion)
  {
    $this->brandExclusion = $brandExclusion;
  }
  
  public function getBrandExclusion()
  {
    return $this->brandExclusion;
  }
  
  public function setContentLanguage($contentLanguage)
  {
    $this->contentLanguage = $contentLanguage;
  }
  
  public function getContentLanguage()
  {
    return $this->contentLanguage;
  }
  
  public function setCouponValueType($couponValueType)
  {
    $this->couponValueType = $couponValueType;
  }
  
  public function getCouponValueType()
  {
    return $this->couponValueType;
  }
  
  public function setCustomRedemptionRestriction($customRedemptionRestriction)
  {
    $this->customRedemptionRestriction = $customRedemptionRestriction;
  }
  
  public function getCustomRedemptionRestriction()
  {
    return $this->customRedemptionRestriction;
  }
  
  public function setFreeGiftDescription($freeGiftDescription)
  {
    $this->freeGiftDescription = $freeGiftDescription;
  }
  
  public function getFreeGiftDescription()
  {
    return $this->freeGiftDescription;
  }
  
  public function setFreeGiftItemId($freeGiftItemId)
  {
    $this->freeGiftItemId = $freeGiftItemId;
  }
  
  public function getFreeGiftItemId()
  {
    return $this->freeGiftItemId;
  }
  
  public function setFreeGiftValue(PriceAmount $freeGiftValue)
  {
    $this->freeGiftValue = $freeGiftValue;
  }
  
  public function getFreeGiftValue()
  {
    return $this->freeGiftValue;
  }
  
  public function setGenericRedemptionCode($genericRedemptionCode)
  {
    $this->genericRedemptionCode = $genericRedemptionCode;
  }
  
  public function getGenericRedemptionCode()
  {
    return $this->genericRedemptionCode;
  }
  
  public function setGetThisQuantityDiscounted($getThisQuantityDiscounted)
  {
    $this->getThisQuantityDiscounted = $getThisQuantityDiscounted;
  }
  
  public function getGetThisQuantityDiscounted()
  {
    return $this->getThisQuantityDiscounted;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setItemGroupId($itemGroupId)
  {
    $this->itemGroupId = $itemGroupId;
  }
  
  public function getItemGroupId()
  {
    return $this->itemGroupId;
  }
  
  public function setItemGroupIdExclusion($itemGroupIdExclusion)
  {
    $this->itemGroupIdExclusion = $itemGroupIdExclusion;
  }
  
  public function getItemGroupIdExclusion()
  {
    return $this->itemGroupIdExclusion;
  }
  
  public function setItemId($itemId)
  {
    $this->itemId = $itemId;
  }
  
  public function getItemId()
  {
    return $this->itemId;
  }
  
  public function setItemIdExclusion($itemIdExclusion)
  {
    $this->itemIdExclusion = $itemIdExclusion;
  }
  
  public function getItemIdExclusion()
  {
    return $this->itemIdExclusion;
  }
  
  public function setLimitQuantity($limitQuantity)
  {
    $this->limitQuantity = $limitQuantity;
  }
  
  public function getLimitQuantity()
  {
    return $this->limitQuantity;
  }
  
  public function setLimitValue(PriceAmount $limitValue)
  {
    $this->limitValue = $limitValue;
  }
  
  public function getLimitValue()
  {
    return $this->limitValue;
  }
  
  public function setLongTitle($longTitle)
  {
    $this->longTitle = $longTitle;
  }
  
  public function getLongTitle()
  {
    return $this->longTitle;
  }
  
  public function setMaxDiscountAmount(PriceAmount $maxDiscountAmount)
  {
    $this->maxDiscountAmount = $maxDiscountAmount;
  }
  
  public function getMaxDiscountAmount()
  {
    return $this->maxDiscountAmount;
  }
  
  public function setMinimumPurchaseAmount(PriceAmount $minimumPurchaseAmount)
  {
    $this->minimumPurchaseAmount = $minimumPurchaseAmount;
  }
  
  public function getMinimumPurchaseAmount()
  {
    return $this->minimumPurchaseAmount;
  }
  
  public function setMinimumPurchaseQuantity($minimumPurchaseQuantity)
  {
    $this->minimumPurchaseQuantity = $minimumPurchaseQuantity;
  }
  
  public function getMinimumPurchaseQuantity()
  {
    return $this->minimumPurchaseQuantity;
  }
  
  public function setMoneyBudget(PriceAmount $moneyBudget)
  {
    $this->moneyBudget = $moneyBudget;
  }
  
  public function getMoneyBudget()
  {
    return $this->moneyBudget;
  }
  
  public function setMoneyOffAmount(PriceAmount $moneyOffAmount)
  {
    $this->moneyOffAmount = $moneyOffAmount;
  }
  
  public function getMoneyOffAmount()
  {
    return $this->moneyOffAmount;
  }
  
  public function setOfferType($offerType)
  {
    $this->offerType = $offerType;
  }
  
  public function getOfferType()
  {
    return $this->offerType;
  }
  
  public function setOrderLimit($orderLimit)
  {
    $this->orderLimit = $orderLimit;
  }
  
  public function getOrderLimit()
  {
    return $this->orderLimit;
  }
  
  public function setPercentOff($percentOff)
  {
    $this->percentOff = $percentOff;
  }
  
  public function getPercentOff()
  {
    return $this->percentOff;
  }
  
  public function setProductApplicability($productApplicability)
  {
    $this->productApplicability = $productApplicability;
  }
  
  public function getProductApplicability()
  {
    return $this->productApplicability;
  }
  
  public function setProductType($productType)
  {
    $this->productType = $productType;
  }
  
  public function getProductType()
  {
    return $this->productType;
  }
  
  public function setProductTypeExclusion($productTypeExclusion)
  {
    $this->productTypeExclusion = $productTypeExclusion;
  }
  
  public function getProductTypeExclusion()
  {
    return $this->productTypeExclusion;
  }
  
  public function setPromotionDestinationIds($promotionDestinationIds)
  {
    $this->promotionDestinationIds = $promotionDestinationIds;
  }
  
  public function getPromotionDestinationIds()
  {
    return $this->promotionDestinationIds;
  }
  
  public function setPromotionDisplayDates($promotionDisplayDates)
  {
    $this->promotionDisplayDates = $promotionDisplayDates;
  }
  
  public function getPromotionDisplayDates()
  {
    return $this->promotionDisplayDates;
  }
  
  public function setPromotionDisplayTimePeriod(TimePeriod $promotionDisplayTimePeriod)
  {
    $this->promotionDisplayTimePeriod = $promotionDisplayTimePeriod;
  }
  
  public function getPromotionDisplayTimePeriod()
  {
    return $this->promotionDisplayTimePeriod;
  }
  
  public function setPromotionEffectiveDates($promotionEffectiveDates)
  {
    $this->promotionEffectiveDates = $promotionEffectiveDates;
  }
  
  public function getPromotionEffectiveDates()
  {
    return $this->promotionEffectiveDates;
  }
  
  public function setPromotionEffectiveTimePeriod(TimePeriod $promotionEffectiveTimePeriod)
  {
    $this->promotionEffectiveTimePeriod = $promotionEffectiveTimePeriod;
  }
  
  public function getPromotionEffectiveTimePeriod()
  {
    return $this->promotionEffectiveTimePeriod;
  }
  
  public function setPromotionId($promotionId)
  {
    $this->promotionId = $promotionId;
  }
  
  public function getPromotionId()
  {
    return $this->promotionId;
  }
  
  public function setPromotionStatus(PromotionPromotionStatus $promotionStatus)
  {
    $this->promotionStatus = $promotionStatus;
  }
  
  public function getPromotionStatus()
  {
    return $this->promotionStatus;
  }
  
  public function setPromotionUrl($promotionUrl)
  {
    $this->promotionUrl = $promotionUrl;
  }
  
  public function getPromotionUrl()
  {
    return $this->promotionUrl;
  }
  
  public function setRedemptionChannel($redemptionChannel)
  {
    $this->redemptionChannel = $redemptionChannel;
  }
  
  public function getRedemptionChannel()
  {
    return $this->redemptionChannel;
  }
  
  public function setRedemptionRestriction($redemptionRestriction)
  {
    $this->redemptionRestriction = $redemptionRestriction;
  }
  
  public function getRedemptionRestriction()
  {
    return $this->redemptionRestriction;
  }
  
  public function setShippingServiceNames($shippingServiceNames)
  {
    $this->shippingServiceNames = $shippingServiceNames;
  }
  
  public function getShippingServiceNames()
  {
    return $this->shippingServiceNames;
  }
  
  public function setStoreApplicability($storeApplicability)
  {
    $this->storeApplicability = $storeApplicability;
  }
  
  public function getStoreApplicability()
  {
    return $this->storeApplicability;
  }
  
  public function setStoreCode($storeCode)
  {
    $this->storeCode = $storeCode;
  }
  
  public function getStoreCode()
  {
    return $this->storeCode;
  }
  
  public function setStoreCodeExclusion($storeCodeExclusion)
  {
    $this->storeCodeExclusion = $storeCodeExclusion;
  }
  
  public function getStoreCodeExclusion()
  {
    return $this->storeCodeExclusion;
  }
  
  public function setTargetCountry($targetCountry)
  {
    $this->targetCountry = $targetCountry;
  }
  
  public function getTargetCountry()
  {
    return $this->targetCountry;
  }
}


class_alias(Promotion::class, 'Google_Service_ShoppingContent_Promotion');
