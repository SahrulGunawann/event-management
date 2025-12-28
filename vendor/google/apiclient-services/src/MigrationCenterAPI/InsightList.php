<?php


namespace Google\Service\MigrationCenterAPI;

class InsightList extends \Google\Collection
{
  protected $collection_key = 'insights';
  protected $insightsType = Insight::class;
  protected $insightsDataType = 'array';
  
  public $updateTime;

  
  public function setInsights($insights)
  {
    $this->insights = $insights;
  }
  
  public function getInsights()
  {
    return $this->insights;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(InsightList::class, 'Google_Service_MigrationCenterAPI_InsightList');
