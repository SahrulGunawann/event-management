<?php


namespace Google\Service\PagespeedInsights;

class MetricSavings extends \Google\Model
{
  protected $internal_gapi_mappings = [
        "cLS" => "CLS",
        "fCP" => "FCP",
        "iNP" => "INP",
        "lCP" => "LCP",
        "tBT" => "TBT",
  ];
  
  public $cLS;
  
  public $fCP;
  
  public $iNP;
  
  public $lCP;
  
  public $tBT;

  public function setCLS($cLS)
  {
    $this->cLS = $cLS;
  }
  public function getCLS()
  {
    return $this->cLS;
  }
  public function setFCP($fCP)
  {
    $this->fCP = $fCP;
  }
  public function getFCP()
  {
    return $this->fCP;
  }
  public function setINP($iNP)
  {
    $this->iNP = $iNP;
  }
  public function getINP()
  {
    return $this->iNP;
  }
  public function setLCP($lCP)
  {
    $this->lCP = $lCP;
  }
  public function getLCP()
  {
    return $this->lCP;
  }
  public function setTBT($tBT)
  {
    $this->tBT = $tBT;
  }
  public function getTBT()
  {
    return $this->tBT;
  }
}


class_alias(MetricSavings::class, 'Google_Service_PagespeedInsights_MetricSavings');
