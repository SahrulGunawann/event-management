<?php


namespace Google\Service\MyBusinessBusinessInformation;

class Location extends \Google\Collection
{
  protected $collection_key = 'serviceItems';
  protected $adWordsLocationExtensionsType = AdWordsLocationExtensions::class;
  protected $adWordsLocationExtensionsDataType = '';
  protected $categoriesType = Categories::class;
  protected $categoriesDataType = '';
  
  public $labels;
  
  public $languageCode;
  protected $latlngType = LatLng::class;
  protected $latlngDataType = '';
  protected $metadataType = Metadata::class;
  protected $metadataDataType = '';
  protected $moreHoursType = MoreHours::class;
  protected $moreHoursDataType = 'array';
  
  public $name;
  protected $openInfoType = OpenInfo::class;
  protected $openInfoDataType = '';
  protected $phoneNumbersType = PhoneNumbers::class;
  protected $phoneNumbersDataType = '';
  protected $profileType = Profile::class;
  protected $profileDataType = '';
  protected $regularHoursType = BusinessHours::class;
  protected $regularHoursDataType = '';
  protected $relationshipDataType = RelationshipData::class;
  protected $relationshipDataDataType = '';
  protected $serviceAreaType = ServiceAreaBusiness::class;
  protected $serviceAreaDataType = '';
  protected $serviceItemsType = ServiceItem::class;
  protected $serviceItemsDataType = 'array';
  protected $specialHoursType = SpecialHours::class;
  protected $specialHoursDataType = '';
  
  public $storeCode;
  protected $storefrontAddressType = PostalAddress::class;
  protected $storefrontAddressDataType = '';
  
  public $title;
  
  public $websiteUri;

  
  public function setAdWordsLocationExtensions(AdWordsLocationExtensions $adWordsLocationExtensions)
  {
    $this->adWordsLocationExtensions = $adWordsLocationExtensions;
  }
  
  public function getAdWordsLocationExtensions()
  {
    return $this->adWordsLocationExtensions;
  }
  
  public function setCategories(Categories $categories)
  {
    $this->categories = $categories;
  }
  
  public function getCategories()
  {
    return $this->categories;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setLatlng(LatLng $latlng)
  {
    $this->latlng = $latlng;
  }
  
  public function getLatlng()
  {
    return $this->latlng;
  }
  
  public function setMetadata(Metadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setMoreHours($moreHours)
  {
    $this->moreHours = $moreHours;
  }
  
  public function getMoreHours()
  {
    return $this->moreHours;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOpenInfo(OpenInfo $openInfo)
  {
    $this->openInfo = $openInfo;
  }
  
  public function getOpenInfo()
  {
    return $this->openInfo;
  }
  
  public function setPhoneNumbers(PhoneNumbers $phoneNumbers)
  {
    $this->phoneNumbers = $phoneNumbers;
  }
  
  public function getPhoneNumbers()
  {
    return $this->phoneNumbers;
  }
  
  public function setProfile(Profile $profile)
  {
    $this->profile = $profile;
  }
  
  public function getProfile()
  {
    return $this->profile;
  }
  
  public function setRegularHours(BusinessHours $regularHours)
  {
    $this->regularHours = $regularHours;
  }
  
  public function getRegularHours()
  {
    return $this->regularHours;
  }
  
  public function setRelationshipData(RelationshipData $relationshipData)
  {
    $this->relationshipData = $relationshipData;
  }
  
  public function getRelationshipData()
  {
    return $this->relationshipData;
  }
  
  public function setServiceArea(ServiceAreaBusiness $serviceArea)
  {
    $this->serviceArea = $serviceArea;
  }
  
  public function getServiceArea()
  {
    return $this->serviceArea;
  }
  
  public function setServiceItems($serviceItems)
  {
    $this->serviceItems = $serviceItems;
  }
  
  public function getServiceItems()
  {
    return $this->serviceItems;
  }
  
  public function setSpecialHours(SpecialHours $specialHours)
  {
    $this->specialHours = $specialHours;
  }
  
  public function getSpecialHours()
  {
    return $this->specialHours;
  }
  
  public function setStoreCode($storeCode)
  {
    $this->storeCode = $storeCode;
  }
  
  public function getStoreCode()
  {
    return $this->storeCode;
  }
  
  public function setStorefrontAddress(PostalAddress $storefrontAddress)
  {
    $this->storefrontAddress = $storefrontAddress;
  }
  
  public function getStorefrontAddress()
  {
    return $this->storefrontAddress;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setWebsiteUri($websiteUri)
  {
    $this->websiteUri = $websiteUri;
  }
  
  public function getWebsiteUri()
  {
    return $this->websiteUri;
  }
}


class_alias(Location::class, 'Google_Service_MyBusinessBusinessInformation_Location');
