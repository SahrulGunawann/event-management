<?php


namespace Google\Service\CivicInfo;

class CivicinfoApiprotosV2RepresentativeInfoData extends \Google\Collection
{
  protected $collection_key = 'officials';
  protected $divisionsType = CivicinfoSchemaV2GeographicDivision::class;
  protected $divisionsDataType = 'map';
  protected $officesType = CivicinfoSchemaV2Office::class;
  protected $officesDataType = 'array';
  protected $officialsType = CivicinfoSchemaV2Official::class;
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


class_alias(CivicinfoApiprotosV2RepresentativeInfoData::class, 'Google_Service_CivicInfo_CivicinfoApiprotosV2RepresentativeInfoData');
