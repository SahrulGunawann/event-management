<?php


namespace Google\Service\PlayableLocations;

class GoogleMapsPlayablelocationsV3LogPlayerReportsRequest extends \Google\Collection
{
  protected $collection_key = 'playerReports';
  protected $clientInfoType = GoogleMapsUnityClientInfo::class;
  protected $clientInfoDataType = '';
  protected $playerReportsType = GoogleMapsPlayablelocationsV3PlayerReport::class;
  protected $playerReportsDataType = 'array';
  public $requestId;

  
  public function setClientInfo(GoogleMapsUnityClientInfo $clientInfo)
  {
    $this->clientInfo = $clientInfo;
  }
  
  public function getClientInfo()
  {
    return $this->clientInfo;
  }
  
  public function setPlayerReports($playerReports)
  {
    $this->playerReports = $playerReports;
  }
  
  public function getPlayerReports()
  {
    return $this->playerReports;
  }
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(GoogleMapsPlayablelocationsV3LogPlayerReportsRequest::class, 'Google_Service_PlayableLocations_GoogleMapsPlayablelocationsV3LogPlayerReportsRequest');
