<?php


namespace Google\Service\AdExchangeBuyerII;

class RowDimensions extends \Google\Model
{
  
  public $publisherIdentifier;
  protected $timeIntervalType = TimeInterval::class;
  protected $timeIntervalDataType = '';

  
  public function setPublisherIdentifier($publisherIdentifier)
  {
    $this->publisherIdentifier = $publisherIdentifier;
  }
  
  public function getPublisherIdentifier()
  {
    return $this->publisherIdentifier;
  }
  
  public function setTimeInterval(TimeInterval $timeInterval)
  {
    $this->timeInterval = $timeInterval;
  }
  
  public function getTimeInterval()
  {
    return $this->timeInterval;
  }
}


class_alias(RowDimensions::class, 'Google_Service_AdExchangeBuyerII_RowDimensions');
