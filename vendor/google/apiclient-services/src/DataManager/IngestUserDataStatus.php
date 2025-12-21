<?php


namespace Google\Service\DataManager;

class IngestUserDataStatus extends \Google\Model
{
  
  public const UPLOAD_MATCH_RATE_RANGE_MATCH_RATE_RANGE_UNKNOWN = 'MATCH_RATE_RANGE_UNKNOWN';
  
  public const UPLOAD_MATCH_RATE_RANGE_MATCH_RATE_RANGE_NOT_ELIGIBLE = 'MATCH_RATE_RANGE_NOT_ELIGIBLE';
  
  public const UPLOAD_MATCH_RATE_RANGE_MATCH_RATE_RANGE_LESS_THAN_20 = 'MATCH_RATE_RANGE_LESS_THAN_20';
  
  public const UPLOAD_MATCH_RATE_RANGE_MATCH_RATE_RANGE_20_TO_30 = 'MATCH_RATE_RANGE_20_TO_30';
  
  public const UPLOAD_MATCH_RATE_RANGE_MATCH_RATE_RANGE_31_TO_40 = 'MATCH_RATE_RANGE_31_TO_40';
  
  public const UPLOAD_MATCH_RATE_RANGE_MATCH_RATE_RANGE_41_TO_50 = 'MATCH_RATE_RANGE_41_TO_50';
  
  public const UPLOAD_MATCH_RATE_RANGE_MATCH_RATE_RANGE_51_TO_60 = 'MATCH_RATE_RANGE_51_TO_60';
  
  public const UPLOAD_MATCH_RATE_RANGE_MATCH_RATE_RANGE_61_TO_70 = 'MATCH_RATE_RANGE_61_TO_70';
  
  public const UPLOAD_MATCH_RATE_RANGE_MATCH_RATE_RANGE_71_TO_80 = 'MATCH_RATE_RANGE_71_TO_80';
  
  public const UPLOAD_MATCH_RATE_RANGE_MATCH_RATE_RANGE_81_TO_90 = 'MATCH_RATE_RANGE_81_TO_90';
  
  public const UPLOAD_MATCH_RATE_RANGE_MATCH_RATE_RANGE_91_TO_100 = 'MATCH_RATE_RANGE_91_TO_100';
  
  public $recordCount;
  
  public $uploadMatchRateRange;
  
  public $userIdentifierCount;

  
  public function setRecordCount($recordCount)
  {
    $this->recordCount = $recordCount;
  }
  
  public function getRecordCount()
  {
    return $this->recordCount;
  }
  
  public function setUploadMatchRateRange($uploadMatchRateRange)
  {
    $this->uploadMatchRateRange = $uploadMatchRateRange;
  }
  
  public function getUploadMatchRateRange()
  {
    return $this->uploadMatchRateRange;
  }
  
  public function setUserIdentifierCount($userIdentifierCount)
  {
    $this->userIdentifierCount = $userIdentifierCount;
  }
  
  public function getUserIdentifierCount()
  {
    return $this->userIdentifierCount;
  }
}


class_alias(IngestUserDataStatus::class, 'Google_Service_DataManager_IngestUserDataStatus');
