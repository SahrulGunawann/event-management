<?php


namespace Google\Service\MyBusinessBusinessInformation;

class Places extends \Google\Collection
{
  protected $collection_key = 'placeInfos';
  protected $placeInfosType = PlaceInfo::class;
  protected $placeInfosDataType = 'array';

  
  public function setPlaceInfos($placeInfos)
  {
    $this->placeInfos = $placeInfos;
  }
  
  public function getPlaceInfos()
  {
    return $this->placeInfos;
  }
}


class_alias(Places::class, 'Google_Service_MyBusinessBusinessInformation_Places');
