<?php


namespace Google\Service\Iam;

class QueryAuditableServicesResponse extends \Google\Collection
{
  protected $collection_key = 'services';
  protected $servicesType = AuditableService::class;
  protected $servicesDataType = 'array';
  public $services;

  
  public function setServices($services)
  {
    $this->services = $services;
  }
  
  public function getServices()
  {
    return $this->services;
  }
}


class_alias(QueryAuditableServicesResponse::class, 'Google_Service_Iam_QueryAuditableServicesResponse');
