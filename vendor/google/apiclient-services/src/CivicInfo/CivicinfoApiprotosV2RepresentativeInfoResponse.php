<?php


namespace Google\Service\CivicInfo;

class CivicinfoApiprotosV2RepresentativeInfoResponse extends \Google\Collection
{
  protected $collection_key = 'officials';
  protected $divisionsType = CivicinfoSchemaV2GeographicDivision::class;
  protected $divisionsDataType = 'map';
  
  public $kind;
  protected $normalizedInputType = CivicinfoSchemaV2SimpleAddressType::class;
  protected $normalizedInputDataType = '';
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
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setNormalizedInput(CivicinfoSchemaV2SimpleAddressType $normalizedInput)
  {
    $this->normalizedInput = $normalizedInput;
  }
  
  public function getNormalizedInput()
  {
    return $this->normalizedInput;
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


class_alias(CivicinfoApiprotosV2RepresentativeInfoResponse::class, 'Google_Service_CivicInfo_CivicinfoApiprotosV2RepresentativeInfoResponse');
