<?php


namespace Google\Service\Safebrowsing;

class GoogleSecuritySafebrowsingV4RiceDeltaEncoding extends \Google\Model
{
  
  public $encodedData;
  
  public $firstValue;
  
  public $numEntries;
  
  public $riceParameter;

  
  public function setEncodedData($encodedData)
  {
    $this->encodedData = $encodedData;
  }
  
  public function getEncodedData()
  {
    return $this->encodedData;
  }
  
  public function setFirstValue($firstValue)
  {
    $this->firstValue = $firstValue;
  }
  
  public function getFirstValue()
  {
    return $this->firstValue;
  }
  
  public function setNumEntries($numEntries)
  {
    $this->numEntries = $numEntries;
  }
  
  public function getNumEntries()
  {
    return $this->numEntries;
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


class_alias(GoogleSecuritySafebrowsingV4RiceDeltaEncoding::class, 'Google_Service_Safebrowsing_GoogleSecuritySafebrowsingV4RiceDeltaEncoding');
