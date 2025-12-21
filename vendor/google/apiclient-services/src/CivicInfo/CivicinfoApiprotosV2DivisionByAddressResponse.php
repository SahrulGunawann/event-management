<?php


namespace Google\Service\CivicInfo;

class CivicinfoApiprotosV2DivisionByAddressResponse extends \Google\Model
{
  protected $divisionsType = CivicinfoSchemaV2GeographicDivision::class;
  protected $divisionsDataType = 'map';
  protected $normalizedInputType = CivicinfoSchemaV2SimpleAddressType::class;
  protected $normalizedInputDataType = '';

  
  public function setDivisions($divisions)
  {
    $this->divisions = $divisions;
  }
  
  public function getDivisions()
  {
    return $this->divisions;
  }
  
  public function setNormalizedInput(CivicinfoSchemaV2SimpleAddressType $normalizedInput)
  {
    $this->normalizedInput = $normalizedInput;
  }
  
  public function getNormalizedInput()
  {
    return $this->normalizedInput;
  }
}


class_alias(CivicinfoApiprotosV2DivisionByAddressResponse::class, 'Google_Service_CivicInfo_CivicinfoApiprotosV2DivisionByAddressResponse');
