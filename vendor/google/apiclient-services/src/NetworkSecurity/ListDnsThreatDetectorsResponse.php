<?php


namespace Google\Service\NetworkSecurity;

class ListDnsThreatDetectorsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $dnsThreatDetectorsType = DnsThreatDetector::class;
  protected $dnsThreatDetectorsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setDnsThreatDetectors($dnsThreatDetectors)
  {
    $this->dnsThreatDetectors = $dnsThreatDetectors;
  }
  
  public function getDnsThreatDetectors()
  {
    return $this->dnsThreatDetectors;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListDnsThreatDetectorsResponse::class, 'Google_Service_NetworkSecurity_ListDnsThreatDetectorsResponse');
