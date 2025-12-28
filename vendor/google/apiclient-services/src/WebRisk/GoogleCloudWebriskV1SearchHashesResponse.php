<?php


namespace Google\Service\WebRisk;

class GoogleCloudWebriskV1SearchHashesResponse extends \Google\Collection
{
  protected $collection_key = 'threats';
  
  public $negativeExpireTime;
  protected $threatsType = GoogleCloudWebriskV1SearchHashesResponseThreatHash::class;
  protected $threatsDataType = 'array';

  
  public function setNegativeExpireTime($negativeExpireTime)
  {
    $this->negativeExpireTime = $negativeExpireTime;
  }
  
  public function getNegativeExpireTime()
  {
    return $this->negativeExpireTime;
  }
  
  public function setThreats($threats)
  {
    $this->threats = $threats;
  }
  
  public function getThreats()
  {
    return $this->threats;
  }
}


class_alias(GoogleCloudWebriskV1SearchHashesResponse::class, 'Google_Service_WebRisk_GoogleCloudWebriskV1SearchHashesResponse');
