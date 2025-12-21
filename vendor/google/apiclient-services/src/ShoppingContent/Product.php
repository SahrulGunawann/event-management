<?php


namespace Google\Service\ShoppingContent;

class Product extends \Google\Collection
{
  protected $collection_key = 'taxes';
  
  public $additionalImageLinks;
  
  public $additionalSizeType;
  
  public $adsGrouping;
  
  public $adsLabels;
  
  public $adsRedirect;
  
  public $adult;
  
  public $ageGroup;
  protected $autoPricingMinPriceType = Price::class;
  protected $autoPricingMinPriceDataType = '';
  
  public $availability;
  
  public $availabilityDate;
  
  public $brand;
  
  public $canonicalLink;
  protected $certificationsType = ProductCertification::class;
  protected $certificationsDataType = 'array';
  
  public $channel;
  protected $cloudExportAdditionalPropertiesType = CloudExportAdditionalProperties::class;
  protected $cloudExportAdditionalPropertiesDataType = 'array';
  
  public $color;
  
  public $condition;
  
  public $contentLanguage;
  protected $costOfGoodsSoldType = Price::class;
  protected $costOfGoodsSoldDataType = '';
  protected $customAttributesType = CustomAttribute::class;
  protected $customAttributesDataType = 'array';
  
  public $customLabel0;
  
  public $customLabel1;
  
  public $customLabel2;
  
  public $customLabel3;
  
  public $customLabel4;
  
  public $description;
  
  public $disclosureDate;
  
  public $displayAdsId;
  
  public $displayAdsLink;
  
  public $displayAdsSimilarIds;
  
  public $displayAdsTitle;
  
  public $displayAdsValue;
  
  public $energyEfficiencyClass;
  
  public $excludedDestinations;
  
  public $expirationDate;
  
  public $externalSellerId;
  
  public $feedLabel;
  protected $freeShippingThresholdType = FreeShippingThreshold::class;
  protected $freeShippingThresholdDataType = 'array';
  
  public $gender;
  
  public $googleProductCategory;
  
  public $gtin;
  
  public $id;
  
  public $identifierExists;
  
  public $imageLink;
  
  public $includedDestinations;
  protected $installmentType = Installment::class;
  protected $installmentDataType = '';
  
  public $isBundle;
  
  public $itemGroupId;
  
  public $kind;
  
  public $lifestyleImageLinks;
  
  public $link;
  
  public $linkTemplate;
  protected $loyaltyProgramType = LoyaltyProgram::class;
  protected $loyaltyProgramDataType = '';
  protected $loyaltyProgramsType = LoyaltyProgram::class;
  protected $loyaltyProgramsDataType = 'array';
  
  public $material;
  
  public $maxEnergyEfficiencyClass;
  
  public $maxHandlingTime;
  protected $maximumRetailPriceType = Price::class;
  protected $maximumRetailPriceDataType = '';
  
  public $minEnergyEfficiencyClass;
  
  public $minHandlingTime;
  
  public $mobileLink;
  
  public $mobileLinkTemplate;
  
  public $mpn;
  
  public $multipack;
  
  public $offerId;
  
  public $pattern;
  
  public $pause;
  
  public $pickupMethod;
  
  public $pickupSla;
  protected $priceType = Price::class;
  protected $priceDataType = '';
  protected $productDetailsType = ProductProductDetail::class;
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
  
  public $promotionIds;
  protected $salePriceType = Price::class;
  protected $salePriceDataType = '';
  
  public $salePriceEffectiveDate;
  
  public $sellOnGoogleQuantity;
  protected $shippingType = ProductShipping::class;
  protected $shippingDataType = 'array';
  protected $shippingHeightType = ProductShippingDimension::class;
  protected $shippingHeightDataType = '';
  
  public $shippingLabel;
  protected $shippingLengthType = ProductShippingDimension::class;
  protected $shippingLengthDataType = '';
  protected $shippingWeightType = ProductShippingWeight::class;
  protected $shippingWeightDataType = '';
  protected $shippingWidthType = ProductShippingDimension::class;
  protected $shippingWidthDataType = '';
  
  public $shoppingAdsExcludedCountries;
  
  public $sizeSystem;
  
  public $sizeType;
  
  public $sizes;
  
  public $source;
  protected $structuredDescriptionType = ProductStructuredDescription::class;
  protected $structuredDescriptionDataType = '';
  protected $structuredTitleType = ProductStructuredTitle::class;
  protected $structuredTitleDataType = '';
  protected $subscriptionCostType = ProductSubscriptionCost::class;
  protected $subscriptionCostDataType = '';
  protected $sustainabilityIncentivesType = ProductSustainabilityIncentive::class;
  protected $sustainabilityIncentivesDataType = 'array';
  
  public $targetCountry;
  
  public $taxCategory;
  protected $taxesType = ProductTax::class;
  protected $taxesDataType = 'array';
  
  public $title;
  
  public $transitTimeLabel;
  protected $unitPricingBaseMeasureType = ProductUnitPricingBaseMeasure::class;
  protected $unitPricingBaseMeasureDataType = '';
  protected $unitPricingMeasureType = ProductUnitPricingMeasure::class;
  protected $unitPricingMeasureDataType = '';
  
  public $virtualModelLink;

  
  public function setAdditionalImageLinks($additionalImageLinks)
  {
    $this->additionalImageLinks = $additionalImageLinks;
  }
  
  public function getAdditionalImageLinks()
  {
    return $this->additionalImageLinks;
  }
  
  public function setAdditionalSizeType($additionalSizeType)
  {
    $this->additionalSizeType = $additionalSizeType;
  }
  
  public function getAdditionalSizeType()
  {
    return $this->additionalSizeType;
  }
  
  public function setAdsGrouping($adsGrouping)
  {
    $this->adsGrouping = $adsGrouping;
  }
  
  public function getAdsGrouping()
  {
    return $this->adsGrouping;
  }
  
  public function setAdsLabels($adsLabels)
  {
    $this->adsLabels = $adsLabels;
  }
  
  public function getAdsLabels()
  {
    return $this->adsLabels;
  }
  
  public function setAdsRedirect($adsRedirect)
  {
    $this->adsRedirect = $adsRedirect;
  }
  
  public function getAdsRedirect()
  {
    return $this->adsRedirect;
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
  
  public function setAutoPricingMinPrice(Price $autoPricingMinPrice)
  {
    $this->autoPricingMinPrice = $autoPricingMinPrice;
  }
  
  public function getAutoPricingMinPrice()
  {
    return $this->autoPricingMinPrice;
  }
  
  public function setAvailability($availability)
  {
    $this->availability = $availability;
  }
  
  public function getAvailability()
  {
    return $this->availability;
  }
  
  public function setAvailabilityDate($availabilityDate)
  {
    $this->availabilityDate = $availabilityDate;
  }
  
  public function getAvailabilityDate()
  {
    return $this->availabilityDate;
  }
  
  public function setBrand($brand)
  {
    $this->brand = $brand;
  }
  
  public function getBrand()
  {
    return $this->brand;
  }
  
  public function setCanonicalLink($canonicalLink)
  {
    $this->canonicalLink = $canonicalLink;
  }
  
  public function getCanonicalLink()
  {
    return $this->canonicalLink;
  }
  
  public function setCertifications($certifications)
  {
    $this->certifications = $certifications;
  }
  
  public function getCertifications()
  {
    return $this->certifications;
  }
  
  public function setChannel($channel)
  {
    $this->channel = $channel;
  }
  
  public function getChannel()
  {
    return $this->channel;
  }
  
  public function setCloudExportAdditionalProperties($cloudExportAdditionalProperties)
  {
    $this->cloudExportAdditionalProperties = $cloudExportAdditionalProperties;
  }
  
  public function getCloudExportAdditionalProperties()
  {
    return $this->cloudExportAdditionalProperties;
  }
  
  public function setColor($color)
  {
    $this->color = $color;
  }
  
  public function getColor()
  {
    return $this->color;
  }
  
  public function setCondition($condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
  
  public function setContentLanguage($contentLanguage)
  {
    $this->contentLanguage = $contentLanguage;
  }
  
  public function getContentLanguage()
  {
    return $this->contentLanguage;
  }
  
  public function setCostOfGoodsSold(Price $costOfGoodsSold)
  {
    $this->costOfGoodsSold = $costOfGoodsSold;
  }
  
  public function getCostOfGoodsSold()
  {
    return $this->costOfGoodsSold;
  }
  
  public function setCustomAttributes($customAttributes)
  {
    $this->customAttributes = $customAttributes;
  }
  
  public function getCustomAttributes()
  {
    return $this->customAttributes;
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
  
  public function setDisclosureDate($disclosureDate)
  {
    $this->disclosureDate = $disclosureDate;
  }
  
  public function getDisclosureDate()
  {
    return $this->disclosureDate;
  }
  
  public function setDisplayAdsId($displayAdsId)
  {
    $this->displayAdsId = $displayAdsId;
  }
  
  public function getDisplayAdsId()
  {
    return $this->displayAdsId;
  }
  
  public function setDisplayAdsLink($displayAdsLink)
  {
    $this->displayAdsLink = $displayAdsLink;
  }
  
  public function getDisplayAdsLink()
  {
    return $this->displayAdsLink;
  }
  
  public function setDisplayAdsSimilarIds($displayAdsSimilarIds)
  {
    $this->displayAdsSimilarIds = $displayAdsSimilarIds;
  }
  
  public function getDisplayAdsSimilarIds()
  {
    return $this->displayAdsSimilarIds;
  }
  
  public function setDisplayAdsTitle($displayAdsTitle)
  {
    $this->displayAdsTitle = $displayAdsTitle;
  }
  
  public function getDisplayAdsTitle()
  {
    return $this->displayAdsTitle;
  }
  public function setDisplayAdsValue($displayAdsValue)
  {
    $this->displayAdsValue = $displayAdsValue;
  }
  public function getDisplayAdsValue()
  {
    return $this->displayAdsValue;
  }
  
  public function setEnergyEfficiencyClass($energyEfficiencyClass)
  {
    $this->energyEfficiencyClass = $energyEfficiencyClass;
  }
  
  public function getEnergyEfficiencyClass()
  {
    return $this->energyEfficiencyClass;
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
  
  public function setExternalSellerId($externalSellerId)
  {
    $this->externalSellerId = $externalSellerId;
  }
  
  public function getExternalSellerId()
  {
    return $this->externalSellerId;
  }
  
  public function setFeedLabel($feedLabel)
  {
    $this->feedLabel = $feedLabel;
  }
  
  public function getFeedLabel()
  {
    return $this->feedLabel;
  }
  
  public function setFreeShippingThreshold($freeShippingThreshold)
  {
    $this->freeShippingThreshold = $freeShippingThreshold;
  }
  
  public function getFreeShippingThreshold()
  {
    return $this->freeShippingThreshold;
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
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setIdentifierExists($identifierExists)
  {
    $this->identifierExists = $identifierExists;
  }
  
  public function getIdentifierExists()
  {
    return $this->identifierExists;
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
  
  public function setInstallment(Installment $installment)
  {
    $this->installment = $installment;
  }
  
  public function getInstallment()
  {
    return $this->installment;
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
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLifestyleImageLinks($lifestyleImageLinks)
  {
    $this->lifestyleImageLinks = $lifestyleImageLinks;
  }
  
  public function getLifestyleImageLinks()
  {
    return $this->lifestyleImageLinks;
  }
  
  public function setLink($link)
  {
    $this->link = $link;
  }
  
  public function getLink()
  {
    return $this->link;
  }
  
  public function setLinkTemplate($linkTemplate)
  {
    $this->linkTemplate = $linkTemplate;
  }
  
  public function getLinkTemplate()
  {
    return $this->linkTemplate;
  }
  
  public function setLoyaltyProgram(LoyaltyProgram $loyaltyProgram)
  {
    $this->loyaltyProgram = $loyaltyProgram;
  }
  
  public function getLoyaltyProgram()
  {
    return $this->loyaltyProgram;
  }
  
  public function setLoyaltyPrograms($loyaltyPrograms)
  {
    $this->loyaltyPrograms = $loyaltyPrograms;
  }
  
  public function getLoyaltyPrograms()
  {
    return $this->loyaltyPrograms;
  }
  
  public function setMaterial($material)
  {
    $this->material = $material;
  }
  
  public function getMaterial()
  {
    return $this->material;
  }
  
  public function setMaxEnergyEfficiencyClass($maxEnergyEfficiencyClass)
  {
    $this->maxEnergyEfficiencyClass = $maxEnergyEfficiencyClass;
  }
  
  public function getMaxEnergyEfficiencyClass()
  {
    return $this->maxEnergyEfficiencyClass;
  }
  
  public function setMaxHandlingTime($maxHandlingTime)
  {
    $this->maxHandlingTime = $maxHandlingTime;
  }
  
  public function getMaxHandlingTime()
  {
    return $this->maxHandlingTime;
  }
  
  public function setMaximumRetailPrice(Price $maximumRetailPrice)
  {
    $this->maximumRetailPrice = $maximumRetailPrice;
  }
  
  public function getMaximumRetailPrice()
  {
    return $this->maximumRetailPrice;
  }
  
  public function setMinEnergyEfficiencyClass($minEnergyEfficiencyClass)
  {
    $this->minEnergyEfficiencyClass = $minEnergyEfficiencyClass;
  }
  
  public function getMinEnergyEfficiencyClass()
  {
    return $this->minEnergyEfficiencyClass;
  }
  
  public function setMinHandlingTime($minHandlingTime)
  {
    $this->minHandlingTime = $minHandlingTime;
  }
  
  public function getMinHandlingTime()
  {
    return $this->minHandlingTime;
  }
  
  public function setMobileLink($mobileLink)
  {
    $this->mobileLink = $mobileLink;
  }
  
  public function getMobileLink()
  {
    return $this->mobileLink;
  }
  
  public function setMobileLinkTemplate($mobileLinkTemplate)
  {
    $this->mobileLinkTemplate = $mobileLinkTemplate;
  }
  
  public function getMobileLinkTemplate()
  {
    return $this->mobileLinkTemplate;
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
  
  public function setOfferId($offerId)
  {
    $this->offerId = $offerId;
  }
  
  public function getOfferId()
  {
    return $this->offerId;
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
  
  public function setPickupMethod($pickupMethod)
  {
    $this->pickupMethod = $pickupMethod;
  }
  
  public function getPickupMethod()
  {
    return $this->pickupMethod;
  }
  
  public function setPickupSla($pickupSla)
  {
    $this->pickupSla = $pickupSla;
  }
  
  public function getPickupSla()
  {
    return $this->pickupSla;
  }
  
  public function setPrice(Price $price)
  {
    $this->price = $price;
  }
  
  public function getPrice()
  {
    return $this->price;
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
  
  public function setPromotionIds($promotionIds)
  {
    $this->promotionIds = $promotionIds;
  }
  
  public function getPromotionIds()
  {
    return $this->promotionIds;
  }
  
  public function setSalePrice(Price $salePrice)
  {
    $this->salePrice = $salePrice;
  }
  
  public function getSalePrice()
  {
    return $this->salePrice;
  }
  
  public function setSalePriceEffectiveDate($salePriceEffectiveDate)
  {
    $this->salePriceEffectiveDate = $salePriceEffectiveDate;
  }
  
  public function getSalePriceEffectiveDate()
  {
    return $this->salePriceEffectiveDate;
  }
  
  public function setSellOnGoogleQuantity($sellOnGoogleQuantity)
  {
    $this->sellOnGoogleQuantity = $sellOnGoogleQuantity;
  }
  
  public function getSellOnGoogleQuantity()
  {
    return $this->sellOnGoogleQuantity;
  }
  
  public function setShipping($shipping)
  {
    $this->shipping = $shipping;
  }
  
  public function getShipping()
  {
    return $this->shipping;
  }
  
  public function setShippingHeight(ProductShippingDimension $shippingHeight)
  {
    $this->shippingHeight = $shippingHeight;
  }
  
  public function getShippingHeight()
  {
    return $this->shippingHeight;
  }
  
  public function setShippingLabel($shippingLabel)
  {
    $this->shippingLabel = $shippingLabel;
  }
  
  public function getShippingLabel()
  {
    return $this->shippingLabel;
  }
  
  public function setShippingLength(ProductShippingDimension $shippingLength)
  {
    $this->shippingLength = $shippingLength;
  }
  
  public function getShippingLength()
  {
    return $this->shippingLength;
  }
  
  public function setShippingWeight(ProductShippingWeight $shippingWeight)
  {
    $this->shippingWeight = $shippingWeight;
  }
  
  public function getShippingWeight()
  {
    return $this->shippingWeight;
  }
  
  public function setShippingWidth(ProductShippingDimension $shippingWidth)
  {
    $this->shippingWidth = $shippingWidth;
  }
  
  public function getShippingWidth()
  {
    return $this->shippingWidth;
  }
  
  public function setShoppingAdsExcludedCountries($shoppingAdsExcludedCountries)
  {
    $this->shoppingAdsExcludedCountries = $shoppingAdsExcludedCountries;
  }
  
  public function getShoppingAdsExcludedCountries()
  {
    return $this->shoppingAdsExcludedCountries;
  }
  
  public function setSizeSystem($sizeSystem)
  {
    $this->sizeSystem = $sizeSystem;
  }
  
  public function getSizeSystem()
  {
    return $this->sizeSystem;
  }
  
  public function setSizeType($sizeType)
  {
    $this->sizeType = $sizeType;
  }
  
  public function getSizeType()
  {
    return $this->sizeType;
  }
  
  public function setSizes($sizes)
  {
    $this->sizes = $sizes;
  }
  
  public function getSizes()
  {
    return $this->sizes;
  }
  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
  
  public function setStructuredDescription(ProductStructuredDescription $structuredDescription)
  {
    $this->structuredDescription = $structuredDescription;
  }
  
  public function getStructuredDescription()
  {
    return $this->structuredDescription;
  }
  
  public function setStructuredTitle(ProductStructuredTitle $structuredTitle)
  {
    $this->structuredTitle = $structuredTitle;
  }
  
  public function getStructuredTitle()
  {
    return $this->structuredTitle;
  }
  
  public function setSubscriptionCost(ProductSubscriptionCost $subscriptionCost)
  {
    $this->subscriptionCost = $subscriptionCost;
  }
  
  public function getSubscriptionCost()
  {
    return $this->subscriptionCost;
  }
  
  public function setSustainabilityIncentives($sustainabilityIncentives)
  {
    $this->sustainabilityIncentives = $sustainabilityIncentives;
  }
  
  public function getSustainabilityIncentives()
  {
    return $this->sustainabilityIncentives;
  }
  
  public function setTargetCountry($targetCountry)
  {
    $this->targetCountry = $targetCountry;
  }
  
  public function getTargetCountry()
  {
    return $this->targetCountry;
  }
  
  public function setTaxCategory($taxCategory)
  {
    $this->taxCategory = $taxCategory;
  }
  
  public function getTaxCategory()
  {
    return $this->taxCategory;
  }
  
  public function setTaxes($taxes)
  {
    $this->taxes = $taxes;
  }
  
  public function getTaxes()
  {
    return $this->taxes;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setTransitTimeLabel($transitTimeLabel)
  {
    $this->transitTimeLabel = $transitTimeLabel;
  }
  
  public function getTransitTimeLabel()
  {
    return $this->transitTimeLabel;
  }
  
  public function setUnitPricingBaseMeasure(ProductUnitPricingBaseMeasure $unitPricingBaseMeasure)
  {
    $this->unitPricingBaseMeasure = $unitPricingBaseMeasure;
  }
  
  public function getUnitPricingBaseMeasure()
  {
    return $this->unitPricingBaseMeasure;
  }
  
  public function setUnitPricingMeasure(ProductUnitPricingMeasure $unitPricingMeasure)
  {
    $this->unitPricingMeasure = $unitPricingMeasure;
  }
  
  public function getUnitPricingMeasure()
  {
    return $this->unitPricingMeasure;
  }
  
  public function setVirtualModelLink($virtualModelLink)
  {
    $this->virtualModelLink = $virtualModelLink;
  }
  
  public function getVirtualModelLink()
  {
    return $this->virtualModelLink;
  }
}


class_alias(Product::class, 'Google_Service_ShoppingContent_Product');
