<?php


namespace Google\Service\OnDemandScanning;

class AnalyzePackagesResponseV1 extends \Google\Model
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


class_alias(AnalyzePackagesResponseV1::class, 'Google_Service_OnDemandScanning_AnalyzePackagesResponseV1');
