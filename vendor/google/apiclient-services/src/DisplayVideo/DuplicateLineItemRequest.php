<?php


namespace Google\Service\DisplayVideo;

class DuplicateLineItemRequest extends \Google\Model
{
  
  public const CONTAINS_EU_POLITICAL_ADS_EU_POLITICAL_ADVERTISING_STATUS_UNKNOWN = 'EU_POLITICAL_ADVERTISING_STATUS_UNKNOWN';
  
  public const CONTAINS_EU_POLITICAL_ADS_CONTAINS_EU_POLITICAL_ADVERTISING = 'CONTAINS_EU_POLITICAL_ADVERTISING';
  
  public const CONTAINS_EU_POLITICAL_ADS_DOES_NOT_CONTAIN_EU_POLITICAL_ADVERTISING = 'DOES_NOT_CONTAIN_EU_POLITICAL_ADVERTISING';
  
  public $containsEuPoliticalAds;
  
  public $targetDisplayName;

  
  public function setContainsEuPoliticalAds($containsEuPoliticalAds)
  {
    $this->containsEuPoliticalAds = $containsEuPoliticalAds;
  }
  
  public function getContainsEuPoliticalAds()
  {
    return $this->containsEuPoliticalAds;
  }
  
  public function setTargetDisplayName($targetDisplayName)
  {
    $this->targetDisplayName = $targetDisplayName;
  }
  
  public function getTargetDisplayName()
  {
    return $this->targetDisplayName;
  }
}


class_alias(DuplicateLineItemRequest::class, 'Google_Service_DisplayVideo_DuplicateLineItemRequest');
