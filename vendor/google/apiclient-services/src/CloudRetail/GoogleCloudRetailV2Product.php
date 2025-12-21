<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2Product extends \Google\Collection
{
  
  public const AVAILABILITY_AVAILABILITY_UNSPECIFIED = 'AVAILABILITY_UNSPECIFIED';
  
  public const AVAILABILITY_IN_STOCK = 'IN_STOCK';
  
  public const AVAILABILITY_OUT_OF_STOCK = 'OUT_OF_STOCK';
  
  public const AVAILABILITY_PREORDER = 'PREORDER';
  
  public const AVAILABILITY_BACKORDER = 'BACKORDER';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_PRIMARY = 'PRIMARY';
  
  public const TYPE_VARIANT = 'VARIANT';
  
  public const TYPE_COLLECTION = 'COLLECTION';
  protected $collection_key = 'variants';
  protected $attributesType = GoogleCloudRetailV2CustomAttribute::class;
  protected $attributesDataType = 'map';
  protected $audienceType = GoogleCloudRetailV2Audience::class;
  protected $audienceDataType = '';
  
  public $availability;
  
  public $availableQuantity;
  
  public $availableTime;
  
  public $brands;
  
  public $categories;
  
  public $collectionMemberIds;
  protected $colorInfoType = GoogleCloudRetailV2ColorInfo::class;
  protected $colorInfoDataType = '';
  
  public $conditions;
  
  public $description;
  
  public $expireTime;
  protected $fulfillmentInfoType = GoogleCloudRetailV2FulfillmentInfo::class;
  protected $fulfillmentInfoDataType = 'array';
  
  public $gtin;
  
  public $id;
  protected $imagesType = GoogleCloudRetailV2Image::class;
  protected $imagesDataType = 'array';
  
  public $languageCode;
  protected $localInventoriesType = GoogleCloudRetailV2LocalInventory::class;
  protected $localInventoriesDataType = 'array';
  
  public $materials;
  
  public $name;
  
  public $patterns;
  protected $priceInfoType = GoogleCloudRetailV2PriceInfo::class;
  protected $priceInfoDataType = '';
  
  public $primaryProductId;
  protected $promotionsType = GoogleCloudRetailV2Promotion::class;
  protected $promotionsDataType = 'array';
  
  public $publishTime;
  protected $ratingType = GoogleCloudRetailV2Rating::class;
  protected $ratingDataType = '';
  
  public $retrievableFields;
  
  public $sizes;
  
  public $tags;
  
  public $title;
  
  public $ttl;
  
  public $type;
  
  public $uri;
  protected $variantsType = GoogleCloudRetailV2Product::class;
  protected $variantsDataType = 'array';

  
  public function setAttributes($attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setAudience(GoogleCloudRetailV2Audience $audience)
  {
    $this->audience = $audience;
  }
  
  public function getAudience()
  {
    return $this->audience;
  }
  
  public function setAvailability($availability)
  {
    $this->availability = $availability;
  }
  
  public function getAvailability()
  {
    return $this->availability;
  }
  
  public function setAvailableQuantity($availableQuantity)
  {
    $this->availableQuantity = $availableQuantity;
  }
  
  public function getAvailableQuantity()
  {
    return $this->availableQuantity;
  }
  
  public function setAvailableTime($availableTime)
  {
    $this->availableTime = $availableTime;
  }
  
  public function getAvailableTime()
  {
    return $this->availableTime;
  }
  
  public function setBrands($brands)
  {
    $this->brands = $brands;
  }
  
  public function getBrands()
  {
    return $this->brands;
  }
  
  public function setCategories($categories)
  {
    $this->categories = $categories;
  }
  
  public function getCategories()
  {
    return $this->categories;
  }
  
  public function setCollectionMemberIds($collectionMemberIds)
  {
    $this->collectionMemberIds = $collectionMemberIds;
  }
  
  public function getCollectionMemberIds()
  {
    return $this->collectionMemberIds;
  }
  
  public function setColorInfo(GoogleCloudRetailV2ColorInfo $colorInfo)
  {
    $this->colorInfo = $colorInfo;
  }
  
  public function getColorInfo()
  {
    return $this->colorInfo;
  }
  
  public function setConditions($conditions)
  {
    $this->conditions = $conditions;
  }
  
  public function getConditions()
  {
    return $this->conditions;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setFulfillmentInfo($fulfillmentInfo)
  {
    $this->fulfillmentInfo = $fulfillmentInfo;
  }
  
  public function getFulfillmentInfo()
  {
    return $this->fulfillmentInfo;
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
  
  public function setImages($images)
  {
    $this->images = $images;
  }
  
  public function getImages()
  {
    return $this->images;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setLocalInventories($localInventories)
  {
    $this->localInventories = $localInventories;
  }
  
  public function getLocalInventories()
  {
    return $this->localInventories;
  }
  
  public function setMaterials($materials)
  {
    $this->materials = $materials;
  }
  
  public function getMaterials()
  {
    return $this->materials;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPatterns($patterns)
  {
    $this->patterns = $patterns;
  }
  
  public function getPatterns()
  {
    return $this->patterns;
  }
  
  public function setPriceInfo(GoogleCloudRetailV2PriceInfo $priceInfo)
  {
    $this->priceInfo = $priceInfo;
  }
  
  public function getPriceInfo()
  {
    return $this->priceInfo;
  }
  
  public function setPrimaryProductId($primaryProductId)
  {
    $this->primaryProductId = $primaryProductId;
  }
  
  public function getPrimaryProductId()
  {
    return $this->primaryProductId;
  }
  
  public function setPromotions($promotions)
  {
    $this->promotions = $promotions;
  }
  
  public function getPromotions()
  {
    return $this->promotions;
  }
  
  public function setPublishTime($publishTime)
  {
    $this->publishTime = $publishTime;
  }
  
  public function getPublishTime()
  {
    return $this->publishTime;
  }
  
  public function setRating(GoogleCloudRetailV2Rating $rating)
  {
    $this->rating = $rating;
  }
  
  public function getRating()
  {
    return $this->rating;
  }
  
  public function setRetrievableFields($retrievableFields)
  {
    $this->retrievableFields = $retrievableFields;
  }
  
  public function getRetrievableFields()
  {
    return $this->retrievableFields;
  }
  
  public function setSizes($sizes)
  {
    $this->sizes = $sizes;
  }
  
  public function getSizes()
  {
    return $this->sizes;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setTtl($ttl)
  {
    $this->ttl = $ttl;
  }
  
  public function getTtl()
  {
    return $this->ttl;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
  
  public function setVariants($variants)
  {
    $this->variants = $variants;
  }
  
  public function getVariants()
  {
    return $this->variants;
  }
}


class_alias(GoogleCloudRetailV2Product::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2Product');
