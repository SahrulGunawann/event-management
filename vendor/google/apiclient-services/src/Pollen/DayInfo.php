<?php


namespace Google\Service\Pollen;

class DayInfo extends \Google\Collection
{
  protected $collection_key = 'pollenTypeInfo';
  protected $dateType = Date::class;
  protected $dateDataType = '';
  protected $plantInfoType = PlantInfo::class;
  protected $plantInfoDataType = 'array';
  protected $pollenTypeInfoType = PollenTypeInfo::class;
  protected $pollenTypeInfoDataType = 'array';

  
  public function setDate(Date $date)
  {
    $this->date = $date;
  }
  
  public function getDate()
  {
    return $this->date;
  }
  
  public function setPlantInfo($plantInfo)
  {
    $this->plantInfo = $plantInfo;
  }
  
  public function getPlantInfo()
  {
    return $this->plantInfo;
  }
  
  public function setPollenTypeInfo($pollenTypeInfo)
  {
    $this->pollenTypeInfo = $pollenTypeInfo;
  }
  
  public function getPollenTypeInfo()
  {
    return $this->pollenTypeInfo;
  }
}


class_alias(DayInfo::class, 'Google_Service_Pollen_DayInfo');
