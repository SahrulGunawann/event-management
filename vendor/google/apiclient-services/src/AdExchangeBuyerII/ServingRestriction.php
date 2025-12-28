<?php


namespace Google\Service\AdExchangeBuyerII;

class ServingRestriction extends \Google\Collection
{
  
  public const STATUS_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  
  public const STATUS_DISAPPROVAL = 'DISAPPROVAL';
  
  public const STATUS_PENDING_REVIEW = 'PENDING_REVIEW';
  protected $collection_key = 'disapprovalReasons';
  protected $contextsType = ServingContext::class;
  protected $contextsDataType = 'array';
  protected $disapprovalType = Disapproval::class;
  protected $disapprovalDataType = '';
  protected $disapprovalReasonsType = Disapproval::class;
  protected $disapprovalReasonsDataType = 'array';
  
  public $status;

  
  public function setContexts($contexts)
  {
    $this->contexts = $contexts;
  }
  
  public function getContexts()
  {
    return $this->contexts;
  }
  
  public function setDisapproval(Disapproval $disapproval)
  {
    $this->disapproval = $disapproval;
  }
  
  public function getDisapproval()
  {
    return $this->disapproval;
  }
  
  public function setDisapprovalReasons($disapprovalReasons)
  {
    $this->disapprovalReasons = $disapprovalReasons;
  }
  
  public function getDisapprovalReasons()
  {
    return $this->disapprovalReasons;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(ServingRestriction::class, 'Google_Service_AdExchangeBuyerII_ServingRestriction');
