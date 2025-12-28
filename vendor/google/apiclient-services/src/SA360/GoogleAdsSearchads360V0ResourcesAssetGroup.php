<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesAssetGroup extends \Google\Collection
{
  
  public const AD_STRENGTH_UNSPECIFIED = 'UNSPECIFIED';
  
  public const AD_STRENGTH_UNKNOWN = 'UNKNOWN';
  
  public const AD_STRENGTH_PENDING = 'PENDING';
  
  public const AD_STRENGTH_NO_ADS = 'NO_ADS';
  
  public const AD_STRENGTH_POOR = 'POOR';
  
  public const AD_STRENGTH_AVERAGE = 'AVERAGE';
  
  public const AD_STRENGTH_GOOD = 'GOOD';
  
  public const AD_STRENGTH_EXCELLENT = 'EXCELLENT';
  
  public const STATUS_UNSPECIFIED = 'UNSPECIFIED';
  
  public const STATUS_UNKNOWN = 'UNKNOWN';
  
  public const STATUS_ENABLED = 'ENABLED';
  
  public const STATUS_PAUSED = 'PAUSED';
  
  public const STATUS_REMOVED = 'REMOVED';
  protected $collection_key = 'finalUrls';
  
  public $adStrength;
  
  public $campaign;
  
  public $finalMobileUrls;
  
  public $finalUrls;
  
  public $id;
  
  public $name;
  
  public $path1;
  
  public $path2;
  
  public $resourceName;
  
  public $status;

  
  public function setAdStrength($adStrength)
  {
    $this->adStrength = $adStrength;
  }
  
  public function getAdStrength()
  {
    return $this->adStrength;
  }
  
  public function setCampaign($campaign)
  {
    $this->campaign = $campaign;
  }
  
  public function getCampaign()
  {
    return $this->campaign;
  }
  
  public function setFinalMobileUrls($finalMobileUrls)
  {
    $this->finalMobileUrls = $finalMobileUrls;
  }
  
  public function getFinalMobileUrls()
  {
    return $this->finalMobileUrls;
  }
  
  public function setFinalUrls($finalUrls)
  {
    $this->finalUrls = $finalUrls;
  }
  
  public function getFinalUrls()
  {
    return $this->finalUrls;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesAssetGroup::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesAssetGroup');
