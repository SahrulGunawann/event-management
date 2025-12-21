<?php


namespace Google\Service\Safebrowsing;

class GoogleSecuritySafebrowsingV5RiceDeltaEncoded256Bit extends \Google\Model
{
  
  public $encodedData;
  
  public $entriesCount;
  
  public $firstValueFirstPart;
  
  public $firstValueFourthPart;
  
  public $firstValueSecondPart;
  
  public $firstValueThirdPart;
  
  public $riceParameter;

  
  public function setEncodedData($encodedData)
  {
    $this->encodedData = $encodedData;
  }
  
  public function getEncodedData()
  {
    return $this->encodedData;
  }
  
  public function setEntriesCount($entriesCount)
  {
    $this->entriesCount = $entriesCount;
  }
  
  public function getEntriesCount()
  {
    return $this->entriesCount;
  }
  
  public function setFirstValueFirstPart($firstValueFirstPart)
  {
    $this->firstValueFirstPart = $firstValueFirstPart;
  }
  
  public function getFirstValueFirstPart()
  {
    return $this->firstValueFirstPart;
  }
  
  public function setFirstValueFourthPart($firstValueFourthPart)
  {
    $this->firstValueFourthPart = $firstValueFourthPart;
  }
  
  public function getFirstValueFourthPart()
  {
    return $this->firstValueFourthPart;
  }
  
  public function setFirstValueSecondPart($firstValueSecondPart)
  {
    $this->firstValueSecondPart = $firstValueSecondPart;
  }
  
  public function getFirstValueSecondPart()
  {
    return $this->firstValueSecondPart;
  }
  
  public function setFirstValueThirdPart($firstValueThirdPart)
  {
    $this->firstValueThirdPart = $firstValueThirdPart;
  }
  
  public function getFirstValueThirdPart()
  {
    return $this->firstValueThirdPart;
  }
  
  public function setRiceParameter($riceParameter)
  {
    $this->riceParameter = $riceParameter;
  }
  
  public function getRiceParameter()
  {
    return $this->riceParameter;
  }
}


class_alias(GoogleSecuritySafebrowsingV5RiceDeltaEncoded256Bit::class, 'Google_Service_Safebrowsing_GoogleSecuritySafebrowsingV5RiceDeltaEncoded256Bit');
