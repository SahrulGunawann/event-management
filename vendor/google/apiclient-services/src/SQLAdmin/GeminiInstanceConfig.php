<?php


namespace Google\Service\SQLAdmin;

class GeminiInstanceConfig extends \Google\Model
{
  
  public $activeQueryEnabled;
  
  public $entitled;
  
  public $flagRecommenderEnabled;
  
  public $googleVacuumMgmtEnabled;
  
  public $indexAdvisorEnabled;
  
  public $oomSessionCancelEnabled;

  
  public function setActiveQueryEnabled($activeQueryEnabled)
  {
    $this->activeQueryEnabled = $activeQueryEnabled;
  }
  
  public function getActiveQueryEnabled()
  {
    return $this->activeQueryEnabled;
  }
  
  public function setEntitled($entitled)
  {
    $this->entitled = $entitled;
  }
  
  public function getEntitled()
  {
    return $this->entitled;
  }
  
  public function setFlagRecommenderEnabled($flagRecommenderEnabled)
  {
    $this->flagRecommenderEnabled = $flagRecommenderEnabled;
  }
  
  public function getFlagRecommenderEnabled()
  {
    return $this->flagRecommenderEnabled;
  }
  
  public function setGoogleVacuumMgmtEnabled($googleVacuumMgmtEnabled)
  {
    $this->googleVacuumMgmtEnabled = $googleVacuumMgmtEnabled;
  }
  
  public function getGoogleVacuumMgmtEnabled()
  {
    return $this->googleVacuumMgmtEnabled;
  }
  
  public function setIndexAdvisorEnabled($indexAdvisorEnabled)
  {
    $this->indexAdvisorEnabled = $indexAdvisorEnabled;
  }
  
  public function getIndexAdvisorEnabled()
  {
    return $this->indexAdvisorEnabled;
  }
  
  public function setOomSessionCancelEnabled($oomSessionCancelEnabled)
  {
    $this->oomSessionCancelEnabled = $oomSessionCancelEnabled;
  }
  
  public function getOomSessionCancelEnabled()
  {
    return $this->oomSessionCancelEnabled;
  }
}


class_alias(GeminiInstanceConfig::class, 'Google_Service_SQLAdmin_GeminiInstanceConfig');
