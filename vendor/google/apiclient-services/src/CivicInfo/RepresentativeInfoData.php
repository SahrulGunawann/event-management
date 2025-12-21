<?php


namespace Google\Service\CivicInfo;

class RepresentativeInfoData extends \Google\Collection
{
  protected $collection_key = 'officials';
  protected $divisionsType = GeographicDivision::class;
  protected $divisionsDataType = 'map';
  protected $officesType = Office::class;
  protected $officesDataType = 'array';
  protected $officialsType = Official::class;
  protected $officialsDataType = 'array';

  
  public function setDivisions($divisions)
  {
    $this->divisions = $divisions;
  }
  
  public function getDivisions()
  {
    return $this->divisions;
  }
  
  public function setOffices($offices)
  {
    $this->offices = $offices;
  }
  
  public function getOffices()
  {
    return $this->offices;
  }
  
  public function setOfficials($officials)
  {
    $this->officials = $officials;
  }
  
  public function getOfficials()
  {
    return $this->officials;
  }
}


class_alias(RepresentativeInfoData::class, 'Google_Service_CivicInfo_RepresentativeInfoData');
