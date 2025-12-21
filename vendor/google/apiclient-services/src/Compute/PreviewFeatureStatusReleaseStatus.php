<?php


namespace Google\Service\Compute;

class PreviewFeatureStatusReleaseStatus extends \Google\Model
{
  public const STAGE_DEPRECATED = 'DEPRECATED';
  public const STAGE_GA = 'GA';
  public const STAGE_PREVIEW = 'PREVIEW';
  public const STAGE_STAGE_UNSPECIFIED = 'STAGE_UNSPECIFIED';
  
  public $stage;
  protected $updateDateType = Date::class;
  protected $updateDateDataType = '';

  
  public function setStage($stage)
  {
    $this->stage = $stage;
  }
  
  public function getStage()
  {
    return $this->stage;
  }
  
  public function setUpdateDate(Date $updateDate)
  {
    $this->updateDate = $updateDate;
  }
  
  public function getUpdateDate()
  {
    return $this->updateDate;
  }
}


class_alias(PreviewFeatureStatusReleaseStatus::class, 'Google_Service_Compute_PreviewFeatureStatusReleaseStatus');
