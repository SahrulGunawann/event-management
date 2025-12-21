<?php


namespace Google\Service\Firestore;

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


class_alias(QueryPlan::class, 'Google_Service_Firestore_QueryPlan');
