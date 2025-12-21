<?php


namespace Google\Service\ContainerAnalysis;

class Risk extends \Google\Model
{
  protected $cisaKevType = CISAKnownExploitedVulnerabilities::class;
  protected $cisaKevDataType = '';
  protected $epssType = ExploitPredictionScoringSystem::class;
  protected $epssDataType = '';

  
  public function setCisaKev(CISAKnownExploitedVulnerabilities $cisaKev)
  {
    $this->cisaKev = $cisaKev;
  }
  
  public function getCisaKev()
  {
    return $this->cisaKev;
  }
  
  public function setEpss(ExploitPredictionScoringSystem $epss)
  {
    $this->epss = $epss;
  }
  
  public function getEpss()
  {
    return $this->epss;
  }
}


class_alias(Risk::class, 'Google_Service_ContainerAnalysis_Risk');
