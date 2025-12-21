<?php


namespace Google\Service\VersionHistory;

class Release extends \Google\Collection
{
  protected $collection_key = 'rolloutData';
  
  public $fraction;
  
  public $fractionGroup;
  
  public $name;
  
  public $pinnable;
  protected $rolloutDataType = RolloutData::class;
  protected $rolloutDataDataType = 'array';
  protected $servingType = Interval::class;
  protected $servingDataType = '';
  
  public $version;

  public function setFraction($fraction)
  {
    $this->fraction = $fraction;
  }
  public function getFraction()
  {
    return $this->fraction;
  }
  
  public function setFractionGroup($fractionGroup)
  {
    $this->fractionGroup = $fractionGroup;
  }
  
  public function getFractionGroup()
  {
    return $this->fractionGroup;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPinnable($pinnable)
  {
    $this->pinnable = $pinnable;
  }
  
  public function getPinnable()
  {
    return $this->pinnable;
  }
  
  public function setRolloutData($rolloutData)
  {
    $this->rolloutData = $rolloutData;
  }
  
  public function getRolloutData()
  {
    return $this->rolloutData;
  }
  
  public function setServing(Interval $serving)
  {
    $this->serving = $serving;
  }
  
  public function getServing()
  {
    return $this->serving;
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


class_alias(Release::class, 'Google_Service_VersionHistory_Release');
