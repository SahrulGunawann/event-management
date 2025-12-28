<?php


namespace Google\Service\BigQueryDataPolicyService;

class AddGranteesRequest extends \Google\Collection
{
  protected $collection_key = 'grantees';
  
  public $grantees;

  
  public function setGrantees($grantees)
  {
    $this->grantees = $grantees;
  }
  
  public function getGrantees()
  {
    return $this->grantees;
  }
}


class_alias(AddGranteesRequest::class, 'Google_Service_BigQueryDataPolicyService_AddGranteesRequest');
