<?php


namespace Google\Service\ShoppingContent;

class FreeListingsProgramStatus extends \Google\Collection
{
  
  public const GLOBAL_STATE_PROGRAM_STATE_UNSPECIFIED = 'PROGRAM_STATE_UNSPECIFIED';
  
  public const GLOBAL_STATE_NOT_ENABLED = 'NOT_ENABLED';
  
  public const GLOBAL_STATE_NO_OFFERS_UPLOADED = 'NO_OFFERS_UPLOADED';
  
  public const GLOBAL_STATE_ENABLED = 'ENABLED';
  protected $collection_key = 'regionStatuses';
  
  public $globalState;
  protected $regionStatusesType = FreeListingsProgramStatusRegionStatus::class;
  protected $regionStatusesDataType = 'array';

  
  public function setGlobalState($globalState)
  {
    $this->globalState = $globalState;
  }
  
  public function getGlobalState()
  {
    return $this->globalState;
  }
  
  public function setRegionStatuses($regionStatuses)
  {
    $this->regionStatuses = $regionStatuses;
  }
  
  public function getRegionStatuses()
  {
    return $this->regionStatuses;
  }
}


class_alias(FreeListingsProgramStatus::class, 'Google_Service_ShoppingContent_FreeListingsProgramStatus');
