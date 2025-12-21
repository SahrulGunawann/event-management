<?php


namespace Google\Service\OnDemandScanning;

class AnalyzePackagesResponse extends \Google\Model
{
  
  public $scan;

  
  public function setScan($scan)
  {
    $this->scan = $scan;
  }
  
  public function getScan()
  {
    return $this->scan;
  }
}


class_alias(AnalyzePackagesResponse::class, 'Google_Service_OnDemandScanning_AnalyzePackagesResponse');
