<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1UpdateAppGroupAppKeyRequest extends \Google\Collection
{
  protected $collection_key = 'apiProducts';
  
  public $action;
  
  public $apiProducts;
  protected $appGroupAppKeyType = GoogleCloudApigeeV1AppGroupAppKey::class;
  protected $appGroupAppKeyDataType = '';

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setApiProducts($apiProducts)
  {
    $this->apiProducts = $apiProducts;
  }
  
  public function getApiProducts()
  {
    return $this->apiProducts;
  }
  
  public function setAppGroupAppKey(GoogleCloudApigeeV1AppGroupAppKey $appGroupAppKey)
  {
    $this->appGroupAppKey = $appGroupAppKey;
  }
  
  public function getAppGroupAppKey()
  {
    return $this->appGroupAppKey;
  }
}


class_alias(GoogleCloudApigeeV1UpdateAppGroupAppKeyRequest::class, 'Google_Service_Apigee_GoogleCloudApigeeV1UpdateAppGroupAppKeyRequest');
