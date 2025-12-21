<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2LifecycleDisabledPolicy extends \Google\Model
{
  
  public $hideInSearch;
  
  public $showInApply;

  
  public function setHideInSearch($hideInSearch)
  {
    $this->hideInSearch = $hideInSearch;
  }
  
  public function getHideInSearch()
  {
    return $this->hideInSearch;
  }
  
  public function setShowInApply($showInApply)
  {
    $this->showInApply = $showInApply;
  }
  
  public function getShowInApply()
  {
    return $this->showInApply;
  }
}


class_alias(GoogleAppsDriveLabelsV2LifecycleDisabledPolicy::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2LifecycleDisabledPolicy');
