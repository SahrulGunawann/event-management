<?php


namespace Google\Service\WebRisk;

class GoogleCloudWebriskV1SearchUrisResponse extends \Google\Model
{
  protected $threatType = GoogleCloudWebriskV1SearchUrisResponseThreatUri::class;
  protected $threatDataType = '';

  
  public function setThreat(GoogleCloudWebriskV1SearchUrisResponseThreatUri $threat)
  {
    $this->threat = $threat;
  }
  
  public function getThreat()
  {
    return $this->threat;
  }
}


class_alias(GoogleCloudWebriskV1SearchUrisResponse::class, 'Google_Service_WebRisk_GoogleCloudWebriskV1SearchUrisResponse');
