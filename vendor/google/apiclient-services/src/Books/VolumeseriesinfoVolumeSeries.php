<?php


namespace Google\Service\Books;

class VolumeseriesinfoVolumeSeries extends \Google\Collection
{
  protected $collection_key = 'issue';
  protected $issueType = VolumeseriesinfoVolumeSeriesIssue::class;
  protected $issueDataType = 'array';
  
  public $orderNumber;
  
  public $seriesBookType;
  
  public $seriesId;

  
  public function setIssue($issue)
  {
    $this->issue = $issue;
  }
  
  public function getIssue()
  {
    return $this->issue;
  }
  
  public function setOrderNumber($orderNumber)
  {
    $this->orderNumber = $orderNumber;
  }
  
  public function getOrderNumber()
  {
    return $this->orderNumber;
  }
  
  public function setSeriesBookType($seriesBookType)
  {
    $this->seriesBookType = $seriesBookType;
  }
  
  public function getSeriesBookType()
  {
    return $this->seriesBookType;
  }
  
  public function setSeriesId($seriesId)
  {
    $this->seriesId = $seriesId;
  }
  
  public function getSeriesId()
  {
    return $this->seriesId;
  }
}


class_alias(VolumeseriesinfoVolumeSeries::class, 'Google_Service_Books_VolumeseriesinfoVolumeSeries');
