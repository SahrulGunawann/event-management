<?php


namespace Google\Service\GamesConfiguration;

class AchievementConfigurationDetail extends \Google\Model
{
  protected $descriptionType = LocalizedStringBundle::class;
  protected $descriptionDataType = '';
  
  public $iconUrl;
  
  public $kind;
  protected $nameType = LocalizedStringBundle::class;
  protected $nameDataType = '';
  
  public $pointValue;
  
  public $sortRank;

  
  public function setDescription(LocalizedStringBundle $description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setIconUrl($iconUrl)
  {
    $this->iconUrl = $iconUrl;
  }
  
  public function getIconUrl()
  {
    return $this->iconUrl;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName(LocalizedStringBundle $name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPointValue($pointValue)
  {
    $this->pointValue = $pointValue;
  }
  
  public function getPointValue()
  {
    return $this->pointValue;
  }
  
  public function setSortRank($sortRank)
  {
    $this->sortRank = $sortRank;
  }
  
  public function getSortRank()
  {
    return $this->sortRank;
  }
}


class_alias(AchievementConfigurationDetail::class, 'Google_Service_GamesConfiguration_AchievementConfigurationDetail');
