<?php


namespace Google\Service\Books;

class VolumeseriesinfoVolumeSeriesIssue extends \Google\Model
{
  
  public $issueDisplayNumber;
  
  public $issueOrderNumber;

  
  public function setIssueDisplayNumber($issueDisplayNumber)
  {
    $this->issueDisplayNumber = $issueDisplayNumber;
  }
  
  public function getIssueDisplayNumber()
  {
    return $this->issueDisplayNumber;
  }
  
  public function setIssueOrderNumber($issueOrderNumber)
  {
    $this->issueOrderNumber = $issueOrderNumber;
  }
  
  public function getIssueOrderNumber()
  {
    return $this->issueOrderNumber;
  }
}


class_alias(VolumeseriesinfoVolumeSeriesIssue::class, 'Google_Service_Books_VolumeseriesinfoVolumeSeriesIssue');
