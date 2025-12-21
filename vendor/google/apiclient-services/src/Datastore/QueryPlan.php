<?php


namespace Google\Service\Datastore;

class QueryPlan extends \Google\Model
{
  
  public $planInfo;

  
  public function setPlanInfo($planInfo)
  {
    $this->planInfo = $planInfo;
  }
  
  public function getPlanInfo()
  {
    return $this->planInfo;
  }
}


class_alias(QueryPlan::class, 'Google_Service_Datastore_QueryPlan');
