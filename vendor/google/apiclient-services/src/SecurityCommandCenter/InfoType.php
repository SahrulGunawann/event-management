<?php


namespace Google\Service\SecurityCommandCenter;

class InfoType extends \Google\Model
{
  
  public $name;
  protected $sensitivityScoreType = SensitivityScore::class;
  protected $sensitivityScoreDataType = '';
  
  public $version;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSensitivityScore(SensitivityScore $sensitivityScore)
  {
    $this->sensitivityScore = $sensitivityScore;
  }
  
  public function getSensitivityScore()
  {
    return $this->sensitivityScore;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(InfoType::class, 'Google_Service_SecurityCommandCenter_InfoType');
