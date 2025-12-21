<?php


namespace Google\Service\DisplayVideo;

class DoubleVerify extends \Google\Collection
{
  protected $collection_key = 'avoidedAgeRatings';
  protected $appStarRatingType = DoubleVerifyAppStarRating::class;
  protected $appStarRatingDataType = '';
  
  public $avoidedAgeRatings;
  protected $brandSafetyCategoriesType = DoubleVerifyBrandSafetyCategories::class;
  protected $brandSafetyCategoriesDataType = '';
  
  public $customSegmentId;
  protected $displayViewabilityType = DoubleVerifyDisplayViewability::class;
  protected $displayViewabilityDataType = '';
  protected $fraudInvalidTrafficType = DoubleVerifyFraudInvalidTraffic::class;
  protected $fraudInvalidTrafficDataType = '';
  protected $videoViewabilityType = DoubleVerifyVideoViewability::class;
  protected $videoViewabilityDataType = '';

  
  public function setAppStarRating(DoubleVerifyAppStarRating $appStarRating)
  {
    $this->appStarRating = $appStarRating;
  }
  
  public function getAppStarRating()
  {
    return $this->appStarRating;
  }
  
  public function setAvoidedAgeRatings($avoidedAgeRatings)
  {
    $this->avoidedAgeRatings = $avoidedAgeRatings;
  }
  
  public function getAvoidedAgeRatings()
  {
    return $this->avoidedAgeRatings;
  }
  
  public function setBrandSafetyCategories(DoubleVerifyBrandSafetyCategories $brandSafetyCategories)
  {
    $this->brandSafetyCategories = $brandSafetyCategories;
  }
  
  public function getBrandSafetyCategories()
  {
    return $this->brandSafetyCategories;
  }
  
  public function setCustomSegmentId($customSegmentId)
  {
    $this->customSegmentId = $customSegmentId;
  }
  
  public function getCustomSegmentId()
  {
    return $this->customSegmentId;
  }
  
  public function setDisplayViewability(DoubleVerifyDisplayViewability $displayViewability)
  {
    $this->displayViewability = $displayViewability;
  }
  
  public function getDisplayViewability()
  {
    return $this->displayViewability;
  }
  
  public function setFraudInvalidTraffic(DoubleVerifyFraudInvalidTraffic $fraudInvalidTraffic)
  {
    $this->fraudInvalidTraffic = $fraudInvalidTraffic;
  }
  
  public function getFraudInvalidTraffic()
  {
    return $this->fraudInvalidTraffic;
  }
  
  public function setVideoViewability(DoubleVerifyVideoViewability $videoViewability)
  {
    $this->videoViewability = $videoViewability;
  }
  
  public function getVideoViewability()
  {
    return $this->videoViewability;
  }
}


class_alias(DoubleVerify::class, 'Google_Service_DisplayVideo_DoubleVerify');
