<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0CommonSearchAds360ResponsiveSearchAdInfo extends \Google\Collection
{
  protected $collection_key = 'headlines';
  
  public $adTrackingId;
  protected $descriptionsType = GoogleAdsSearchads360V0CommonAdTextAsset::class;
  protected $descriptionsDataType = 'array';
  protected $headlinesType = GoogleAdsSearchads360V0CommonAdTextAsset::class;
  protected $headlinesDataType = 'array';
  
  public $path1;
  
  public $path2;

  
  public function setAdTrackingId($adTrackingId)
  {
    $this->adTrackingId = $adTrackingId;
  }
  
  public function getAdTrackingId()
  {
    return $this->adTrackingId;
  }
  
  public function setDescriptions($descriptions)
  {
    $this->descriptions = $descriptions;
  }
  
  public function getDescriptions()
  {
    return $this->descriptions;
  }
  
  public function setHeadlines($headlines)
  {
    $this->headlines = $headlines;
  }
  
  public function getHeadlines()
  {
    return $this->headlines;
  }
  
  public function setPath1($path1)
  {
    $this->path1 = $path1;
  }
  
  public function getPath1()
  {
    return $this->path1;
  }
  
  public function setPath2($path2)
  {
    $this->path2 = $path2;
  }
  
  public function getPath2()
  {
    return $this->path2;
  }
}


class_alias(GoogleAdsSearchads360V0CommonSearchAds360ResponsiveSearchAdInfo::class, 'Google_Service_SA360_GoogleAdsSearchads360V0CommonSearchAds360ResponsiveSearchAdInfo');
