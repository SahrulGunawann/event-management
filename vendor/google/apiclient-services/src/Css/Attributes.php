<?php


namespace Google\Service\Css;

class Attributes extends \Google\Collection
{
  protected $collection_key = 'sizeTypes';
  
  public $additionalImageLinks;
  
  public $adult;
  
  public $ageGroup;
  
  public $brand;
  protected $certificationsType = Certification::class;
  protected $certificationsDataType = 'array';
  
  public $color;
  
  public $cppAdsRedirect;
  
  public $cppLink;
  
  public $cppMobileLink;
  
  public $customLabel0;
  
  public $customLabel1;
  
  public $customLabel2;
  
  public $customLabel3;
  
  public $customLabel4;
  
  public $description;
  
  public $excludedDestinations;
  
  public $expirationDate;
  
  public $gender;
  
  public $googleProductCategory;
  
  public $gtin;
  
  public $headlineOfferCondition;
  protected $headlineOfferInstallmentType = HeadlineOfferInstallment::class;
  protected $headlineOfferInstallmentDataType = '';
  
  public $headlineOfferLink;
  
  public $headlineOfferMobileLink;
  protected $headlineOfferPriceType = Price::class;
  protected $headlineOfferPriceDataType = '';
  protected $headlineOfferShippingPriceType = Price::class;
  protected $headlineOfferShippingPriceDataType = '';
  protected $headlineOfferSubscriptionCostType = HeadlineOfferSubscriptionCost::class;
  protected $headlineOfferSubscriptionCostDataType = '';
  protected $highPriceType = Price::class;
  protected $highPriceDataType = '';
  
  public $imageLink;
  
  public $includedDestinations;
  
  public $isBundle;
  
  public $itemGroupId;
  protected $lowPriceType = Price::class;
  protected $lowPriceDataType = '';
  
  public $material;
  
  public $mpn;
  
  public $multipack;
  
  public $numberOfOffers;
  
  public $pattern;
  
  public $pause;
  protected $productDetailsType = ProductDetail::class;
  protected $productDetailsDataType = 'array';
  protected $productHeightType = ProductDimension::class;
  protected $productHeightDataType = '';
  
  public $productHighlights;
  protected $productLengthType = ProductDimension::class;
  protected $productLengthDataType = '';
  
  public $productTypes;
  protected $productWeightType = ProductWeight::class;
  protected $productWeightDataType = '';
  protected $productWidthType = ProductDimension::class;
  protected $productWidthDataType = '';
  
  public $size;
  
  public $sizeSystem;
  
  public $sizeTypes;
  
  public $title;

  
  public function setAdditionalImageLinks($additionalImageLinks)
  {
    $this->additionalImageLinks = $additionalImageLinks;
  }
  
  public function getAdditionalImageLinks()
  {
    return $this->additionalImageLinks;
  }
  
  public function setAdult($adult)
  {
    $this->adult = $adult;
  }
  
  public function getAdult()
  {
    return $this->adult;
  }
  
  public function setAgeGroup($ageGroup)
  {
    $this->ageGroup = $ageGroup;
  }
  
  public function getAgeGroup()
  {
    return $this->ageGroup;
  }
  
  public function setBrand($brand)
  {
    $this->brand = $brand;
  }
  
  public function getBrand()
  {
    return $this->brand;
  }
  
  public function setCertifications($certifications)
  {
    $this->certifications = $certifications;
  }
  
  public function getCertifications()
  {
    return $this->certifications;
  }
  
  public function setColor($color)
  {
    $this->color = $color;
  }
  
  public function getColor()
  {
    return $this->color;
  }
  
  public function setCppAdsRedirect($cppAdsRedirect)
  {
    $this->cppAdsRedirect = $cppAdsRedirect;
  }
  
  public function getCppAdsRedirect()
  {
    return $this->cppAdsRedirect;
  }
  
  public function setCppLink($cppLink)
  {
    $this->cppLink = $cppLink;
  }
  
  public function getCppLink()
  {
    return $this->cppLink;
  }
  
  public function setCppMobileLink($cppMobileLink)
  {
    $this->cppMobileLink = $cppMobileLink;
  }
  
  public function getCppMobileLink()
  {
    return $this->cppMobileLink;
  }
  
  public function setCustomLabel0($customLabel0)
  {
    $this->customLabel0 = $customLabel0;
  }
  
  public function getCustomLabel0()
  {
    return $this->customLabel0;
  }
  
  public function setCustomLabel1($customLabel1)
  {
    $this->customLabel1 = $customLabel1;
  }
  
  public function getCustomLabel1()
  {
    return $this->customLabel1;
  }
  
  public function setCustomLabel2($customLabel2)
  {
    $this->customLabel2 = $customLabel2;
  }
  
  public function getCustomLabel2()
  {
    return $this->customLabel2;
  }
  
  public function setCustomLabel3($customLabel3)
  {
    $this->customLabel3 = $customLabel3;
  }
  
  public function getCustomLabel3()
  {
    return $this->customLabel3;
  }
  
  public function setCustomLabel4($customLabel4)
  {
    $this->customLabel4 = $customLabel4;
  }
  
  public function getCustomLabel4()
  {
    return $this->customLabel4;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setExcludedDestinations($excludedDestinations)
  {
    $this->excludedDestinations = $excludedDestinations;
  }
  
  public function getExcludedDestinations()
  {
    return $this->excludedDestinations;
  }
  
  public function setExpirationDate($expirationDate)
  {
    $this->expirationDate = $expirationDate;
  }
  
  public function getExpirationDate()
  {
    return $this->expirationDate;
  }
  
  public function setGender($gender)
  {
    $this->gender = $gender;
  }
  
  public function getGender()
  {
    return $this->gender;
  }
  
  public function setGoogleProductCategory($googleProductCategory)
  {
    $this->googleProductCategory = $googleProductCategory;
  }
  
  public function getGoogleProductCategory()
  {
    return $this->googleProductCategory;
  }
  
  public function setGtin($gtin)
  {
    $this->gtin = $gtin;
  }
  
  public function getGtin()
  {
    return $this->gtin;
  }
  
  public function setHeadlineOfferCondition($headlineOfferCondition)
  {
    $this->headlineOfferCondition = $headlineOfferCondition;
  }
  
  public function getHeadlineOfferCondition()
  {
    return $this->headlineOfferCondition;
  }
  
  public function setHeadlineOfferInstallment(HeadlineOfferInstallment $headlineOfferInstallment)
  {
    $this->headlineOfferInstallment = $headlineOfferInstallment;
  }
  
  public function getHeadlineOfferInstallment()
  {
    return $this->headlineOfferInstallment;
  }
  
  public function setHeadlineOfferLink($headlineOfferLink)
  {
    $this->headlineOfferLink = $headlineOfferLink;
  }
  
  public function getHeadlineOfferLink()
  {
    return $this->headlineOfferLink;
  }
  
  public function setHeadlineOfferMobileLink($headlineOfferMobileLink)
  {
    $this->headlineOfferMobileLink = $headlineOfferMobileLink;
  }
  
  public function getHeadlineOfferMobileLink()
  {
    return $this->headlineOfferMobileLink;
  }
  
  public function setHeadlineOfferPrice(Price $headlineOfferPrice)
  {
    $this->headlineOfferPrice = $headlineOfferPrice;
  }
  
  public function getHeadlineOfferPrice()
  {
    return $this->headlineOfferPrice;
  }
  
  public function setHeadlineOfferShippingPrice(Price $headlineOfferShippingPrice)
  {
    $this->headlineOfferShippingPrice = $headlineOfferShippingPrice;
  }
  
  public function getHeadlineOfferShippingPrice()
  {
    return $this->headlineOfferShippingPrice;
  }
  
  public function setHeadlineOfferSubscriptionCost(HeadlineOfferSubscriptionCost $headlineOfferSubscriptionCost)
  {
    $this->headlineOfferSubscriptionCost = $headlineOfferSubscriptionCost;
  }
  
  public function getHeadlineOfferSubscriptionCost()
  {
    return $this->headlineOfferSubscriptionCost;
  }
  
  public function setHighPrice(Price $highPrice)
  {
    $this->highPrice = $highPrice;
  }
  
  public function getHighPrice()
  {
    return $this->highPrice;
  }
  
  public function setImageLink($imageLink)
  {
    $this->imageLink = $imageLink;
  }
  
  public function getImageLink()
  {
    return $this->imageLink;
  }
  
  public function setIncludedDestinations($includedDestinations)
  {
    $this->includedDestinations = $includedDestinations;
  }
  
  public function getIncludedDestinations()
  {
    return $this->includedDestinations;
  }
  
  public function setIsBundle($isBundle)
  {
    $this->isBundle = $isBundle;
  }
  
  public function getIsBundle()
  {
    return $this->isBundle;
  }
  
  public function setItemGroupId($itemGroupId)
  {
    $this->itemGroupId = $itemGroupId;
  }
  
  public function getItemGroupId()
  {
    return $this->itemGroupId;
  }
  
  public function setLowPrice(Price $lowPrice)
  {
    $this->lowPrice = $lowPrice;
  }
  
  public function getLowPrice()
  {
    return $this->lowPrice;
  }
  
  public function setMaterial($material)
  {
    $this->material = $material;
  }
  
  public function getMaterial()
  {
    return $this->material;
  }
  
  public function setMpn($mpn)
  {
    $this->mpn = $mpn;
  }
  
  public function getMpn()
  {
    return $this->mpn;
  }
  
  public function setMultipack($multipack)
  {
    $this->multipack = $multipack;
  }
  
  public function getMultipack()
  {
    return $this->multipack;
  }
  
  public function setNumberOfOffers($numberOfOffers)
  {
    $this->numberOfOffers = $numberOfOffers;
  }
  
  public function getNumberOfOffers()
  {
    return $this->numberOfOffers;
  }
  
  public function setPattern($pattern)
  {
    $this->pattern = $pattern;
  }
  
  public function getPattern()
  {
    return $this->pattern;
  }
  
  public function setPause($pause)
  {
    $this->pause = $pause;
  }
  
  public function getPause()
  {
    return $this->pause;
  }
  
  public function setProductDetails($productDetails)
  {
    $this->productDetails = $productDetails;
  }
  
  public function getProductDetails()
  {
    return $this->productDetails;
  }
  
  public function setProductHeight(ProductDimension $productHeight)
  {
    $this->productHeight = $productHeight;
  }
  
  public function getProductHeight()
  {
    return $this->productHeight;
  }
  
  public function setProductHighlights($productHighlights)
  {
    $this->productHighlights = $productHighlights;
  }
  
  public function getProductHighlights()
  {
    return $this->productHighlights;
  }
  
  public function setProductLength(ProductDimension $productLength)
  {
    $this->productLength = $productLength;
  }
  
  public function getProductLength()
  {
    return $this->productLength;
  }
  
  public function setProductTypes($productTypes)
  {
    $this->productTypes = $productTypes;
  }
  
  public function getProductTypes()
  {
    return $this->productTypes;
  }
  
  public function setProductWeight(ProductWeight $productWeight)
  {
    $this->productWeight = $productWeight;
  }
  
  public function getProductWeight()
  {
    return $this->productWeight;
  }
  
  public function setProductWidth(ProductDimension $productWidth)
  {
    $this->productWidth = $productWidth;
  }
  
  public function getProductWidth()
  {
    return $this->productWidth;
  }
  
  public function setSize($size)
  {
    $this->size = $size;
  }
  
  public function getSize()
  {
    return $this->size;
  }
  
  public function setSizeSystem($sizeSystem)
  {
    $this->sizeSystem = $sizeSystem;
  }
  
  public function getSizeSystem()
  {
    return $this->sizeSystem;
  }
  
  public function setSizeTypes($sizeTypes)
  {
    $this->sizeTypes = $sizeTypes;
  }
  
  public function getSizeTypes()
  {
    return $this->sizeTypes;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(Attributes::class, 'Google_Service_Css_Attributes');
