<?php


namespace Google\Service\GamesConfiguration;

class LeaderboardConfigurationDetail extends \Google\Model
{
  
  public $iconUrl;
  
  public $kind;
  protected $nameType = LocalizedStringBundle::class;
  protected $nameDataType = '';
  protected $scoreFormatType = GamesNumberFormatConfiguration::class;
  protected $scoreFormatDataType = '';
  
  public $sortRank;

  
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
  
  public function setScoreFormat(GamesNumberFormatConfiguration $scoreFormat)
  {
    $this->scoreFormat = $scoreFormat;
  }
  
  public function getScoreFormat()
  {
    return $this->scoreFormat;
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


class_alias(LeaderboardConfigurationDetail::class, 'Google_Service_GamesConfiguration_LeaderboardConfigurationDetail');
