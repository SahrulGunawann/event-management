<?php


namespace Google\Service\CloudDeploy;

class TimedPromoteReleaseCondition extends \Google\Collection
{
  protected $collection_key = 'targetsList';
  
  public $nextPromotionTime;
  protected $targetsListType = Targets::class;
  protected $targetsListDataType = 'array';

  
  public function setNextPromotionTime($nextPromotionTime)
  {
    $this->nextPromotionTime = $nextPromotionTime;
  }
  
  public function getNextPromotionTime()
  {
    return $this->nextPromotionTime;
  }
  
  public function setTargetsList($targetsList)
  {
    $this->targetsList = $targetsList;
  }
  
  public function getTargetsList()
  {
    return $this->targetsList;
  }
}


class_alias(TimedPromoteReleaseCondition::class, 'Google_Service_CloudDeploy_TimedPromoteReleaseCondition');
