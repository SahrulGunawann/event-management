<?php


namespace Google\Service\ServiceUsage;

class ImportAdminQuotaPoliciesResponse extends \Google\Collection
{
  protected $collection_key = 'policies';
  protected $policiesType = AdminQuotaPolicy::class;
  protected $policiesDataType = 'array';

  
  public function setPolicies($policies)
  {
    $this->policies = $policies;
  }
  
  public function getPolicies()
  {
    return $this->policies;
  }
}


class_alias(ImportAdminQuotaPoliciesResponse::class, 'Google_Service_ServiceUsage_ImportAdminQuotaPoliciesResponse');
