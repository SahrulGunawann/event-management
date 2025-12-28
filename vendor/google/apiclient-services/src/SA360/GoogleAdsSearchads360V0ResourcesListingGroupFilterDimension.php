<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesListingGroupFilterDimension extends \Google\Model
{
  protected $productBiddingCategoryType = GoogleAdsSearchads360V0ResourcesListingGroupFilterDimensionProductBiddingCategory::class;
  protected $productBiddingCategoryDataType = '';
  protected $productBrandType = GoogleAdsSearchads360V0ResourcesListingGroupFilterDimensionProductBrand::class;
  protected $productBrandDataType = '';
  protected $productChannelType = GoogleAdsSearchads360V0ResourcesListingGroupFilterDimensionProductChannel::class;
  protected $productChannelDataType = '';
  protected $productConditionType = GoogleAdsSearchads360V0ResourcesListingGroupFilterDimensionProductCondition::class;
  protected $productConditionDataType = '';
  protected $productCustomAttributeType = GoogleAdsSearchads360V0ResourcesListingGroupFilterDimensionProductCustomAttribute::class;
  protected $productCustomAttributeDataType = '';
  protected $productItemIdType = GoogleAdsSearchads360V0ResourcesListingGroupFilterDimensionProductItemId::class;
  protected $productItemIdDataType = '';
  protected $productTypeType = GoogleAdsSearchads360V0ResourcesListingGroupFilterDimensionProductType::class;
  protected $productTypeDataType = '';

  
  public function setProductBiddingCategory(GoogleAdsSearchads360V0ResourcesListingGroupFilterDimensionProductBiddingCategory $productBiddingCategory)
  {
    $this->productBiddingCategory = $productBiddingCategory;
  }
  
  public function getProductBiddingCategory()
  {
    return $this->productBiddingCategory;
  }
  
  public function setProductBrand(GoogleAdsSearchads360V0ResourcesListingGroupFilterDimensionProductBrand $productBrand)
  {
    $this->productBrand = $productBrand;
  }
  
  public function getProductBrand()
  {
    return $this->productBrand;
  }
  
  public function setProductChannel(GoogleAdsSearchads360V0ResourcesListingGroupFilterDimensionProductChannel $productChannel)
  {
    $this->productChannel = $productChannel;
  }
  
  public function getProductChannel()
  {
    return $this->productChannel;
  }
  
  public function setProductCondition(GoogleAdsSearchads360V0ResourcesListingGroupFilterDimensionProductCondition $productCondition)
  {
    $this->productCondition = $productCondition;
  }
  
  public function getProductCondition()
  {
    return $this->productCondition;
  }
  
  public function setProductCustomAttribute(GoogleAdsSearchads360V0ResourcesListingGroupFilterDimensionProductCustomAttribute $productCustomAttribute)
  {
    $this->productCustomAttribute = $productCustomAttribute;
  }
  
  public function getProductCustomAttribute()
  {
    return $this->productCustomAttribute;
  }
  
  public function setProductItemId(GoogleAdsSearchads360V0ResourcesListingGroupFilterDimensionProductItemId $productItemId)
  {
    $this->productItemId = $productItemId;
  }
  
  public function getProductItemId()
  {
    return $this->productItemId;
  }
  
  public function setProductType(GoogleAdsSearchads360V0ResourcesListingGroupFilterDimensionProductType $productType)
  {
    $this->productType = $productType;
  }
  
  public function getProductType()
  {
    return $this->productType;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesListingGroupFilterDimension::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesListingGroupFilterDimension');
