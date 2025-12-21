<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2CloudDlpInspection extends \Google\Model
{
  
  public $fullScan;
  
  public $infoType;
  
  public $infoTypeCount;
  
  public $inspectJob;

  
  public function setFullScan($fullScan)
  {
    $this->fullScan = $fullScan;
  }
  
  public function getFullScan()
  {
    return $this->fullScan;
  }
  
  public function setInfoType($infoType)
  {
    $this->infoType = $infoType;
  }
  
  public function getInfoType()
  {
    return $this->infoType;
  }
  
  public function setInfoTypeCount($infoTypeCount)
  {
    $this->infoTypeCount = $infoTypeCount;
  }
  
  public function getInfoTypeCount()
  {
    return $this->infoTypeCount;
  }
  
  public function setInspectJob($inspectJob)
  {
    $this->inspectJob = $inspectJob;
  }
  
  public function getInspectJob()
  {
    return $this->inspectJob;
  }
}


class_alias(GoogleCloudSecuritycenterV2CloudDlpInspection::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2CloudDlpInspection');
