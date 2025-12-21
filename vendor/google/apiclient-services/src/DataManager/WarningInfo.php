<?php


namespace Google\Service\DataManager;

class WarningInfo extends \Google\Collection
{
  protected $collection_key = 'warningCounts';
  protected $warningCountsType = WarningCount::class;
  protected $warningCountsDataType = 'array';

  
  public function setWarningCounts($warningCounts)
  {
    $this->warningCounts = $warningCounts;
  }
  
  public function getWarningCounts()
  {
    return $this->warningCounts;
  }
}


class_alias(WarningInfo::class, 'Google_Service_DataManager_WarningInfo');
