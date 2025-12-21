<?php


namespace Google\Service\DoubleClickBidManager;

class QueryMetadata extends \Google\Collection
{
  
  public const FORMAT_FORMAT_UNSPECIFIED = 'FORMAT_UNSPECIFIED';
  
  public const FORMAT_CSV = 'CSV';
  
  public const FORMAT_XLSX = 'XLSX';
  protected $collection_key = 'shareEmailAddress';
  protected $dataRangeType = DataRange::class;
  protected $dataRangeDataType = '';
  
  public $format;
  
  public $sendNotification;
  
  public $shareEmailAddress;
  
  public $title;

  
  public function setDataRange(DataRange $dataRange)
  {
    $this->dataRange = $dataRange;
  }
  
  public function getDataRange()
  {
    return $this->dataRange;
  }
  
  public function setFormat($format)
  {
    $this->format = $format;
  }
  
  public function getFormat()
  {
    return $this->format;
  }
  
  public function setSendNotification($sendNotification)
  {
    $this->sendNotification = $sendNotification;
  }
  
  public function getSendNotification()
  {
    return $this->sendNotification;
  }
  
  public function setShareEmailAddress($shareEmailAddress)
  {
    $this->shareEmailAddress = $shareEmailAddress;
  }
  
  public function getShareEmailAddress()
  {
    return $this->shareEmailAddress;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(QueryMetadata::class, 'Google_Service_DoubleClickBidManager_QueryMetadata');
