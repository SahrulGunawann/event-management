<?php


namespace Google\Service\PlayableLocations;

class GoogleMapsPlayablelocationsV3LogImpressionsRequest extends \Google\Collection
{
  protected $collection_key = 'impressions';
  protected $clientInfoType = GoogleMapsUnityClientInfo::class;
  protected $clientInfoDataType = '';
  protected $impressionsType = GoogleMapsPlayablelocationsV3Impression::class;
  protected $impressionsDataType = 'array';
  public $requestId;

  
  public function setClientInfo(GoogleMapsUnityClientInfo $clientInfo)
  {
    $this->clientInfo = $clientInfo;
  }
  
  public function getClientInfo()
  {
    return $this->clientInfo;
  }
  
  public function setImpressions($impressions)
  {
    $this->impressions = $impressions;
  }
  
  public function getImpressions()
  {
    return $this->impressions;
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


class_alias(GoogleMapsPlayablelocationsV3LogImpressionsRequest::class, 'Google_Service_PlayableLocations_GoogleMapsPlayablelocationsV3LogImpressionsRequest');
