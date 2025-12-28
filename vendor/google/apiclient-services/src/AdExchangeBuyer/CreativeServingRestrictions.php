<?php


namespace Google\Service\AdExchangeBuyer;

class CreativeServingRestrictions extends \Google\Collection
{
  protected $collection_key = 'disapprovalReasons';
  protected $contextsType = CreativeServingRestrictionsContexts::class;
  protected $contextsDataType = 'array';
  protected $disapprovalReasonsType = CreativeServingRestrictionsDisapprovalReasons::class;
  protected $disapprovalReasonsDataType = 'array';
  public $reason;

  
  public function setContexts($contexts)
  {
    $this->contexts = $contexts;
  }
  
  public function getContexts()
  {
    return $this->contexts;
  }
  
  public function setDisapprovalReasons($disapprovalReasons)
  {
    $this->disapprovalReasons = $disapprovalReasons;
  }
  
  public function getDisapprovalReasons()
  {
    return $this->disapprovalReasons;
  }
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  public function getReason()
  {
    return $this->reason;
  }
}


class_alias(CreativeServingRestrictions::class, 'Google_Service_AdExchangeBuyer_CreativeServingRestrictions');
