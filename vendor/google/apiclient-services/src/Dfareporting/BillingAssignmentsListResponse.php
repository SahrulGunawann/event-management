<?php


namespace Google\Service\Dfareporting;

class BillingAssignmentsListResponse extends \Google\Collection
{
  protected $collection_key = 'billingAssignments';
  protected $billingAssignmentsType = BillingAssignment::class;
  protected $billingAssignmentsDataType = 'array';
  
  public $kind;

  
  public function setBillingAssignments($billingAssignments)
  {
    $this->billingAssignments = $billingAssignments;
  }
  
  public function getBillingAssignments()
  {
    return $this->billingAssignments;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(BillingAssignmentsListResponse::class, 'Google_Service_Dfareporting_BillingAssignmentsListResponse');
