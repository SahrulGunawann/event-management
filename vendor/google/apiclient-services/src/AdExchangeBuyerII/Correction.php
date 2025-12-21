<?php


namespace Google\Service\AdExchangeBuyerII;

class Correction extends \Google\Collection
{
  
  public const TYPE_CORRECTION_TYPE_UNSPECIFIED = 'CORRECTION_TYPE_UNSPECIFIED';
  
  public const TYPE_VENDOR_IDS_ADDED = 'VENDOR_IDS_ADDED';
  
  public const TYPE_SSL_ATTRIBUTE_REMOVED = 'SSL_ATTRIBUTE_REMOVED';
  
  public const TYPE_FLASH_FREE_ATTRIBUTE_REMOVED = 'FLASH_FREE_ATTRIBUTE_REMOVED';
  
  public const TYPE_FLASH_FREE_ATTRIBUTE_ADDED = 'FLASH_FREE_ATTRIBUTE_ADDED';
  
  public const TYPE_REQUIRED_ATTRIBUTE_ADDED = 'REQUIRED_ATTRIBUTE_ADDED';
  
  public const TYPE_REQUIRED_VENDOR_ADDED = 'REQUIRED_VENDOR_ADDED';
  
  public const TYPE_SSL_ATTRIBUTE_ADDED = 'SSL_ATTRIBUTE_ADDED';
  
  public const TYPE_IN_BANNER_VIDEO_ATTRIBUTE_ADDED = 'IN_BANNER_VIDEO_ATTRIBUTE_ADDED';
  
  public const TYPE_MRAID_ATTRIBUTE_ADDED = 'MRAID_ATTRIBUTE_ADDED';
  
  public const TYPE_FLASH_ATTRIBUTE_REMOVED = 'FLASH_ATTRIBUTE_REMOVED';
  
  public const TYPE_VIDEO_IN_SNIPPET_ATTRIBUTE_ADDED = 'VIDEO_IN_SNIPPET_ATTRIBUTE_ADDED';
  protected $collection_key = 'details';
  protected $contextsType = ServingContext::class;
  protected $contextsDataType = 'array';
  
  public $details;
  
  public $type;

  
  public function setContexts($contexts)
  {
    $this->contexts = $contexts;
  }
  
  public function getContexts()
  {
    return $this->contexts;
  }
  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(Correction::class, 'Google_Service_AdExchangeBuyerII_Correction');
