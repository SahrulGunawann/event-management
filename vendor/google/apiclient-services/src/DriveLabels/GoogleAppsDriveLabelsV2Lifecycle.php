<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2Lifecycle extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_UNPUBLISHED_DRAFT = 'UNPUBLISHED_DRAFT';
  
  public const STATE_PUBLISHED = 'PUBLISHED';
  
  public const STATE_DISABLED = 'DISABLED';
  
  public const STATE_DELETED = 'DELETED';
  protected $disabledPolicyType = GoogleAppsDriveLabelsV2LifecycleDisabledPolicy::class;
  protected $disabledPolicyDataType = '';
  
  public $hasUnpublishedChanges;
  
  public $state;

  
  public function setDisabledPolicy(GoogleAppsDriveLabelsV2LifecycleDisabledPolicy $disabledPolicy)
  {
    $this->disabledPolicy = $disabledPolicy;
  }
  
  public function getDisabledPolicy()
  {
    return $this->disabledPolicy;
  }
  
  public function setHasUnpublishedChanges($hasUnpublishedChanges)
  {
    $this->hasUnpublishedChanges = $hasUnpublishedChanges;
  }
  
  public function getHasUnpublishedChanges()
  {
    return $this->hasUnpublishedChanges;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(GoogleAppsDriveLabelsV2Lifecycle::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2Lifecycle');
