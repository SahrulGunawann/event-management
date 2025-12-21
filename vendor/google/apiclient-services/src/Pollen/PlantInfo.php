<?php


namespace Google\Service\Pollen;

class PlantInfo extends \Google\Model
{
  
  public const CODE_PLANT_UNSPECIFIED = 'PLANT_UNSPECIFIED';
  
  public const CODE_ALDER = 'ALDER';
  
  public const CODE_ASH = 'ASH';
  
  public const CODE_BIRCH = 'BIRCH';
  
  public const CODE_COTTONWOOD = 'COTTONWOOD';
  
  public const CODE_ELM = 'ELM';
  
  public const CODE_MAPLE = 'MAPLE';
  
  public const CODE_OLIVE = 'OLIVE';
  
  public const CODE_JUNIPER = 'JUNIPER';
  
  public const CODE_OAK = 'OAK';
  
  public const CODE_PINE = 'PINE';
  
  public const CODE_CYPRESS_PINE = 'CYPRESS_PINE';
  
  public const CODE_HAZEL = 'HAZEL';
  
  public const CODE_GRAMINALES = 'GRAMINALES';
  
  public const CODE_RAGWEED = 'RAGWEED';
  
  public const CODE_MUGWORT = 'MUGWORT';
  
  public const CODE_JAPANESE_CEDAR = 'JAPANESE_CEDAR';
  
  public const CODE_JAPANESE_CYPRESS = 'JAPANESE_CYPRESS';
  
  public $code;
  
  public $displayName;
  
  public $inSeason;
  protected $indexInfoType = IndexInfo::class;
  protected $indexInfoDataType = '';
  protected $plantDescriptionType = PlantDescription::class;
  protected $plantDescriptionDataType = '';

  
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
  
  public function setPlantDescription(PlantDescription $plantDescription)
  {
    $this->plantDescription = $plantDescription;
  }
  
  public function getPlantDescription()
  {
    return $this->plantDescription;
  }
}


class_alias(PlantInfo::class, 'Google_Service_Pollen_PlantInfo');
