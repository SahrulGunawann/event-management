<?php


namespace Google\Service\CivicInfo;

class DivisionByAddressResponse extends \Google\Model
{
  protected $divisionsType = GeographicDivision::class;
  protected $divisionsDataType = 'map';
  protected $normalizedInputType = SimpleAddressType::class;
  protected $normalizedInputDataType = '';

  
  public function setDivisions($divisions)
  {
    $this->divisions = $divisions;
  }
  
  public function getDivisions()
  {
    return $this->divisions;
  }
  
  public function setNormalizedInput(SimpleAddressType $normalizedInput)
  {
    $this->normalizedInput = $normalizedInput;
  }
  
  public function getNormalizedInput()
  {
    return $this->normalizedInput;
  }
}


class_alias(DivisionByAddressResponse::class, 'Google_Service_CivicInfo_DivisionByAddressResponse');
