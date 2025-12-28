<?php


namespace Google\Service\Reports;

class Activity extends \Google\Collection
{
  protected $collection_key = 'resourceDetails';
  protected $actorType = ActivityActor::class;
  protected $actorDataType = '';
  
  public $etag;
  protected $eventsType = ActivityEvents::class;
  protected $eventsDataType = 'array';
  protected $idType = ActivityId::class;
  protected $idDataType = '';
  
  public $ipAddress;
  
  public $kind;
  protected $networkInfoType = ActivityNetworkInfo::class;
  protected $networkInfoDataType = '';
  
  public $ownerDomain;
  protected $resourceDetailsType = ResourceDetails::class;
  protected $resourceDetailsDataType = 'array';

  
  public function setActor(ActivityActor $actor)
  {
    $this->actor = $actor;
  }
  
  public function getActor()
  {
    return $this->actor;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setEvents($events)
  {
    $this->events = $events;
  }
  
  public function getEvents()
  {
    return $this->events;
  }
  
  public function setId(ActivityId $id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setIpAddress($ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  
  public function getIpAddress()
  {
    return $this->ipAddress;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setNetworkInfo(ActivityNetworkInfo $networkInfo)
  {
    $this->networkInfo = $networkInfo;
  }
  
  public function getNetworkInfo()
  {
    return $this->networkInfo;
  }
  
  public function setOwnerDomain($ownerDomain)
  {
    $this->ownerDomain = $ownerDomain;
  }
  
  public function getOwnerDomain()
  {
    return $this->ownerDomain;
  }
  
  public function setResourceDetails($resourceDetails)
  {
    $this->resourceDetails = $resourceDetails;
  }
  
  public function getResourceDetails()
  {
    return $this->resourceDetails;
  }
}


class_alias(Activity::class, 'Google_Service_Reports_Activity');
