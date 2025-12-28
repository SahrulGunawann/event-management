<?php


namespace Google\Service\ManufacturerCenter;

class Attributes extends \Google\Collection
{
  protected $collection_key = 'videoLink';
  protected $additionalImageLinkType = Image::class;
  protected $additionalImageLinkDataType = 'array';
  
  public $ageGroup;
  
  public $brand;
  protected $capacityType = Capacity::class;
  protected $capacityDataType = '';
  protected $certificationType = GoogleShoppingManufacturersV1ProductCertification::class;
  protected $certificationDataType = 'array';
  
  public $color;
  protected $countType = Count::class;
  protected $countDataType = '';
  
  public $description;
  
  public $disclosureDate;
  
  public $excludedDestination;
  protected $featureDescriptionType = FeatureDescription::class;
  protected $featureDescriptionDataType = 'array';
  
  public $flavor;
  
  public $format;
  
  public $gender;
  protected $groceryType = Grocery::class;
  protected $groceryDataType = '';
  
  public $gtin;
  protected $imageLinkType = Image::class;
  protected $imageLinkDataType = '';
  
  public $includedDestination;
  
  public $intendedCountry;
  
  public $itemGroupId;
  
  public $material;
  
  public $mpn;
  protected $nutritionType = Nutrition::class;
  protected $nutritionDataType = '';
  
  public $pattern;
  protected $productDetailType = ProductDetail::class;
  protected $productDetailDataType = 'array';
  
  public $productHighlight;
  
  public $productLine;
  
  public $productName;
  
  public $productPageUrl;
  
  public $productType;
  
  public $releaseDate;
  
  public $richProductContent;
  
  public $scent;
  
  public $size;
  
  public $sizeSystem;
  
  public $sizeType;
  protected $suggestedRetailPriceType = Price::class;
  protected $suggestedRetailPriceDataType = '';
  
  public $targetClientId;
  
  public $theme;
  
  public $title;
  
  public $videoLink;
  
  public $virtualModelLink;

  
  public function setAdditionalImageLink($additionalImageLink)
  {
    $this->additionalImageLink = $additionalImageLink;
  }
  
  public function getAdditionalImageLink()
  {
    return $this->additionalImageLink;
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
  
  public function setCapacity(Capacity $capacity)
  {
    $this->capacity = $capacity;
  }
  
  public function getCapacity()
  {
    return $this->capacity;
  }
  
  public function setCertification($certification)
  {
    $this->certification = $certification;
  }
  
  public function getCertification()
  {
    return $this->certification;
  }
  
  public function setColor($color)
  {
    $this->color = $color;
  }
  
  public function getColor()
  {
    return $this->color;
  }
  
  public function setCount(Count $count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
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
  
  public function setExcludedDestination($excludedDestination)
  {
    $this->excludedDestination = $excludedDestination;
  }
  
  public function getExcludedDestination()
  {
    return $this->excludedDestination;
  }
  
  public function setFeatureDescription($featureDescription)
  {
    $this->featureDescription = $featureDescription;
  }
  
  public function getFeatureDescription()
  {
    return $this->featureDescription;
  }
  
  public function setFlavor($flavor)
  {
    $this->flavor = $flavor;
  }
  
  public function getFlavor()
  {
    return $this->flavor;
  }
  
  public function setFormat($format)
  {
    $this->format = $format;
  }
  
  public function getFormat()
  {
    return $this->format;
  }
  
  public function setGender($gender)
  {
    $this->gender = $gender;
  }
  
  public function getGender()
  {
    return $this->gender;
  }
  
  public function setGrocery(Grocery $grocery)
  {
    $this->grocery = $grocery;
  }
  
  public function getGrocery()
  {
    return $this->grocery;
  }
  
  public function setGtin($gtin)
  {
    $this->gtin = $gtin;
  }
  
  public function getGtin()
  {
    return $this->gtin;
  }
  
  public function setImageLink(Image $imageLink)
  {
    $this->imageLink = $imageLink;
  }
  
  public function getImageLink()
  {
    return $this->imageLink;
  }
  
  public function setIncludedDestination($includedDestination)
  {
    $this->includedDestination = $includedDestination;
  }
  
  public function getIncludedDestination()
  {
    return $this->includedDestination;
  }
  
  public function setIntendedCountry($intendedCountry)
  {
    $this->intendedCountry = $intendedCountry;
  }
  
  public function getIntendedCountry()
  {
    return $this->intendedCountry;
  }
  
  public function setItemGroupId($itemGroupId)
  {
    $this->itemGroupId = $itemGroupId;
  }
  
  public function getItemGroupId()
  {
    return $this->itemGroupId;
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
  
  public function setNutrition(Nutrition $nutrition)
  {
    $this->nutrition = $nutrition;
  }
  
  public function getNutrition()
  {
    return $this->nutrition;
  }
  
  public function setPattern($pattern)
  {
    $this->pattern = $pattern;
  }
  
  public function getPattern()
  {
    return $this->pattern;
  }
  
  public function setProductDetail($productDetail)
  {
    $this->productDetail = $productDetail;
  }
  
  public function getProductDetail()
  {
    return $this->productDetail;
  }
  
  public function setProductHighlight($productHighlight)
  {
    $this->productHighlight = $productHighlight;
  }
  
  public function getProductHighlight()
  {
    return $this->productHighlight;
  }
  
  public function setProductLine($productLine)
  {
    $this->productLine = $productLine;
  }
  
  public function getProductLine()
  {
    return $this->productLine;
  }
  
  public function setProductName($productName)
  {
    $this->productName = $productName;
  }
  
  public function getProductName()
  {
    return $this->productName;
  }
  
  public function setProductPageUrl($productPageUrl)
  {
    $this->productPageUrl = $productPageUrl;
  }
  
  public function getProductPageUrl()
  {
    return $this->productPageUrl;
  }
  
  public function setProductType($productType)
  {
    $this->productType = $productType;
  }
  
  public function getProductType()
  {
    return $this->productType;
  }
  
  public function setReleaseDate($releaseDate)
  {
    $this->releaseDate = $releaseDate;
  }
  
  public function getReleaseDate()
  {
    return $this->releaseDate;
  }
  
  public function setRichProductContent($richProductContent)
  {
    $this->richProductContent = $richProductContent;
  }
  
  public function getRichProductContent()
  {
    return $this->richProductContent;
  }
  
  public function setScent($scent)
  {
    $this->scent = $scent;
  }
  
  public function getScent()
  {
    return $this->scent;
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
  
  public function setSizeType($sizeType)
  {
    $this->sizeType = $sizeType;
  }
  
  public function getSizeType()
  {
    return $this->sizeType;
  }
  
  public function setSuggestedRetailPrice(Price $suggestedRetailPrice)
  {
    $this->suggestedRetailPrice = $suggestedRetailPrice;
  }
  
  public function getSuggestedRetailPrice()
  {
    return $this->suggestedRetailPrice;
  }
  
  public function setTargetClientId($targetClientId)
  {
    $this->targetClientId = $targetClientId;
  }
  
  public function getTargetClientId()
  {
    return $this->targetClientId;
  }
  
  public function setTheme($theme)
  {
    $this->theme = $theme;
  }
  
  public function getTheme()
  {
    return $this->theme;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setVideoLink($videoLink)
  {
    $this->videoLink = $videoLink;
  }
  
  public function getVideoLink()
  {
    return $this->videoLink;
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


class_alias(Attributes::class, 'Google_Service_ManufacturerCenter_Attributes');
