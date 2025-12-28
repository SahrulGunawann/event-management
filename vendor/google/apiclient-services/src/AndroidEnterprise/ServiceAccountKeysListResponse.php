<?php


namespace Google\Service\AndroidEnterprise;

class ServiceAccountKeysListResponse extends \Google\Collection
{
  protected $collection_key = 'serviceAccountKey';
  protected $serviceAccountKeyType = ServiceAccountKey::class;
  protected $serviceAccountKeyDataType = 'array';

  
  public function setServiceAccountKey($serviceAccountKey)
  {
    $this->serviceAccountKey = $serviceAccountKey;
  }
  
  public function getServiceAccountKey()
  {
    return $this->serviceAccountKey;
  }
}


class_alias(ServiceAccountKeysListResponse::class, 'Google_Service_AndroidEnterprise_ServiceAccountKeysListResponse');
