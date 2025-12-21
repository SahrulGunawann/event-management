<?php


namespace Google\Service\Dfareporting;

class DirectorySiteSettings extends \Google\Model
{
  
  public $activeViewOptOut;
  protected $dfpSettingsType = DfpSettings::class;
  protected $dfpSettingsDataType = '';
  
  public $instreamVideoPlacementAccepted;
  
  public $interstitialPlacementAccepted;

  
  public function setActiveViewOptOut($activeViewOptOut)
  {
    $this->activeViewOptOut = $activeViewOptOut;
  }
  
  public function getActiveViewOptOut()
  {
    return $this->activeViewOptOut;
  }
  
  public function setDfpSettings(DfpSettings $dfpSettings)
  {
    $this->dfpSettings = $dfpSettings;
  }
  
  public function getDfpSettings()
  {
    return $this->dfpSettings;
  }
  
  public function setInstreamVideoPlacementAccepted($instreamVideoPlacementAccepted)
  {
    $this->instreamVideoPlacementAccepted = $instreamVideoPlacementAccepted;
  }
  
  public function getInstreamVideoPlacementAccepted()
  {
    return $this->instreamVideoPlacementAccepted;
  }
  
  public function setInterstitialPlacementAccepted($interstitialPlacementAccepted)
  {
    $this->interstitialPlacementAccepted = $interstitialPlacementAccepted;
  }
  
  public function getInterstitialPlacementAccepted()
  {
    return $this->interstitialPlacementAccepted;
  }
}


class_alias(DirectorySiteSettings::class, 'Google_Service_Dfareporting_DirectorySiteSettings');
