<?php


namespace Google\Service\Dfareporting;

class Report extends \Google\Model
{
  public const FORMAT_CSV = 'CSV';
  public const FORMAT_EXCEL = 'EXCEL';
  public const TYPE_STANDARD = 'STANDARD';
  public const TYPE_REACH = 'REACH';
  public const TYPE_PATH_TO_CONVERSION = 'PATH_TO_CONVERSION';
  public const TYPE_FLOODLIGHT = 'FLOODLIGHT';
  public const TYPE_CROSS_MEDIA_REACH = 'CROSS_MEDIA_REACH';
  
  public $accountId;
  protected $criteriaType = ReportCriteria::class;
  protected $criteriaDataType = '';
  protected $crossMediaReachCriteriaType = ReportCrossMediaReachCriteria::class;
  protected $crossMediaReachCriteriaDataType = '';
  protected $deliveryType = ReportDelivery::class;
  protected $deliveryDataType = '';
  
  public $etag;
  
  public $fileName;
  protected $floodlightCriteriaType = ReportFloodlightCriteria::class;
  protected $floodlightCriteriaDataType = '';
  
  public $format;
  
  public $id;
  
  public $kind;
  
  public $lastModifiedTime;
  
  public $name;
  
  public $ownerProfileId;
  protected $pathToConversionCriteriaType = ReportPathToConversionCriteria::class;
  protected $pathToConversionCriteriaDataType = '';
  protected $reachCriteriaType = ReportReachCriteria::class;
  protected $reachCriteriaDataType = '';
  protected $scheduleType = ReportSchedule::class;
  protected $scheduleDataType = '';
  
  public $subAccountId;
  
  public $type;

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setCriteria(ReportCriteria $criteria)
  {
    $this->criteria = $criteria;
  }
  
  public function getCriteria()
  {
    return $this->criteria;
  }
  
  public function setCrossMediaReachCriteria(ReportCrossMediaReachCriteria $crossMediaReachCriteria)
  {
    $this->crossMediaReachCriteria = $crossMediaReachCriteria;
  }
  
  public function getCrossMediaReachCriteria()
  {
    return $this->crossMediaReachCriteria;
  }
  
  public function setDelivery(ReportDelivery $delivery)
  {
    $this->delivery = $delivery;
  }
  
  public function getDelivery()
  {
    return $this->delivery;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setFileName($fileName)
  {
    $this->fileName = $fileName;
  }
  
  public function getFileName()
  {
    return $this->fileName;
  }
  
  public function setFloodlightCriteria(ReportFloodlightCriteria $floodlightCriteria)
  {
    $this->floodlightCriteria = $floodlightCriteria;
  }
  
  public function getFloodlightCriteria()
  {
    return $this->floodlightCriteria;
  }
  
  public function setFormat($format)
  {
    $this->format = $format;
  }
  
  public function getFormat()
  {
    return $this->format;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLastModifiedTime($lastModifiedTime)
  {
    $this->lastModifiedTime = $lastModifiedTime;
  }
  
  public function getLastModifiedTime()
  {
    return $this->lastModifiedTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOwnerProfileId($ownerProfileId)
  {
    $this->ownerProfileId = $ownerProfileId;
  }
  
  public function getOwnerProfileId()
  {
    return $this->ownerProfileId;
  }
  
  public function setPathToConversionCriteria(ReportPathToConversionCriteria $pathToConversionCriteria)
  {
    $this->pathToConversionCriteria = $pathToConversionCriteria;
  }
  
  public function getPathToConversionCriteria()
  {
    return $this->pathToConversionCriteria;
  }
  
  public function setReachCriteria(ReportReachCriteria $reachCriteria)
  {
    $this->reachCriteria = $reachCriteria;
  }
  
  public function getReachCriteria()
  {
    return $this->reachCriteria;
  }
  
  public function setSchedule(ReportSchedule $schedule)
  {
    $this->schedule = $schedule;
  }
  
  public function getSchedule()
  {
    return $this->schedule;
  }
  
  public function setSubAccountId($subAccountId)
  {
    $this->subAccountId = $subAccountId;
  }
  
  public function getSubAccountId()
  {
    return $this->subAccountId;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(Report::class, 'Google_Service_Dfareporting_Report');
