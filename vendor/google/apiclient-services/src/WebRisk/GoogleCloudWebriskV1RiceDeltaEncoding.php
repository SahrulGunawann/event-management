<?php


namespace Google\Service\WebRisk;

class GoogleCloudWebriskV1RiceDeltaEncoding extends \Google\Model
{
  
  public $encodedData;
  
  public $entryCount;
  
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
  
  public function setEntryCount($entryCount)
  {
    $this->entryCount = $entryCount;
  }
  
  public function getEntryCount()
  {
    return $this->entryCount;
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


class_alias(GoogleCloudWebriskV1RiceDeltaEncoding::class, 'Google_Service_WebRisk_GoogleCloudWebriskV1RiceDeltaEncoding');
