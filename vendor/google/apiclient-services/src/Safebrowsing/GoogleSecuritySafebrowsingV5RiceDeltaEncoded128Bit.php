<?php


namespace Google\Service\Safebrowsing;

class GoogleSecuritySafebrowsingV5RiceDeltaEncoded128Bit extends \Google\Model
{
  
  public $encodedData;
  
  public $entriesCount;
  
  public $firstValueHi;
  
  public $firstValueLo;
  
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
  
  public function setFirstValueHi($firstValueHi)
  {
    $this->firstValueHi = $firstValueHi;
  }
  
  public function getFirstValueHi()
  {
    return $this->firstValueHi;
  }
  
  public function setFirstValueLo($firstValueLo)
  {
    $this->firstValueLo = $firstValueLo;
  }
  
  public function getFirstValueLo()
  {
    return $this->firstValueLo;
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


class_alias(GoogleSecuritySafebrowsingV5RiceDeltaEncoded128Bit::class, 'Google_Service_Safebrowsing_GoogleSecuritySafebrowsingV5RiceDeltaEncoded128Bit');
