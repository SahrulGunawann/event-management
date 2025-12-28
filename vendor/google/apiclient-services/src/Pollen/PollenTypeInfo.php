<?php


namespace Google\Service\Pollen;

class PollenTypeInfo extends \Google\Collection
{
  
  public const CODE_POLLEN_TYPE_UNSPECIFIED = 'POLLEN_TYPE_UNSPECIFIED';
  
  public const CODE_GRASS = 'GRASS';
  
  public const CODE_TREE = 'TREE';
  
  public const CODE_WEED = 'WEED';
  protected $collection_key = 'healthRecommendations';
  
  public $code;
  
  public $displayName;
  
  public $healthRecommendations;
  
  public $inSeason;
  protected $indexInfoType = IndexInfo::class;
  protected $indexInfoDataType = '';

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setHealthRecommendations($healthRecommendations)
  {
    $this->healthRecommendations = $healthRecommendations;
  }
  
  public function getHealthRecommendations()
  {
    return $this->healthRecommendations;
  }
  
  public function setInSeason($inSeason)
  {
    $this->inSeason = $inSeason;
  }
  
  public function getInSeason()
  {
    return $this->inSeason;
  }
  
  public function setIndexInfo(IndexInfo $indexInfo)
  {
    $this->indexInfo = $indexInfo;
  }
  
  public function getIndexInfo()
  {
    return $this->indexInfo;
  }
}


class_alias(PollenTypeInfo::class, 'Google_Service_Pollen_PollenTypeInfo');
