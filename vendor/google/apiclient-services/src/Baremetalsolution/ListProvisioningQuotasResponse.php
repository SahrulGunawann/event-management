<?php


namespace Google\Service\Baremetalsolution;

class ListProvisioningQuotasResponse extends \Google\Collection
{
  protected $collection_key = 'provisioningQuotas';
  
  public $nextPageToken;
  protected $provisioningQuotasType = ProvisioningQuota::class;
  protected $provisioningQuotasDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setProvisioningQuotas($provisioningQuotas)
  {
    $this->provisioningQuotas = $provisioningQuotas;
  }
  
  public function getProvisioningQuotas()
  {
    return $this->provisioningQuotas;
  }
}


class_alias(ListProvisioningQuotasResponse::class, 'Google_Service_Baremetalsolution_ListProvisioningQuotasResponse');
