<?php


namespace Google\Service\Iam;

class QueryAuditableServicesRequest extends \Google\Model
{
  
  public $fullResourceName;

  
  public function setFullResourceName($fullResourceName)
  {
    $this->fullResourceName = $fullResourceName;
  }
  
  public function getFullResourceName()
  {
    return $this->fullResourceName;
  }
}


class_alias(QueryAuditableServicesRequest::class, 'Google_Service_Iam_QueryAuditableServicesRequest');
