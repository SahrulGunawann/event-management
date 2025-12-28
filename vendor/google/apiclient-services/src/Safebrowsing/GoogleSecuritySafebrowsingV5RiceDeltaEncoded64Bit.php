<?php


namespace Google\Service\Safebrowsing;

class GoogleSecuritySafebrowsingV5RiceDeltaEncoded64Bit extends \Google\Model
{
  
  public $encodedData;
  
  public $entriesCount;
  
  public $firstValue;
  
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
  
  public function setFirstValue($firstValue)
  {
    $this->firstValue = $firstValue;
  }
  
  public function getFirstValue()
  {
    return $this->firstValue;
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


class_alias(GoogleSecuritySafebrowsingV5RiceDeltaEncoded64Bit::class, 'Google_Service_Safebrowsing_GoogleSecuritySafebrowsingV5RiceDeltaEncoded64Bit');
