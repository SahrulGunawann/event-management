<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1Access extends \Google\Model
{
  protected $internal_gapi_mappings = [
        "get" => "Get",
        "remove" => "Remove",
        "set" => "Set",
  ];
  protected $getType = GoogleCloudApigeeV1AccessGet::class;
  protected $getDataType = '';
  protected $removeType = GoogleCloudApigeeV1AccessRemove::class;
  protected $removeDataType = '';
  protected $setType = GoogleCloudApigeeV1AccessSet::class;
  protected $setDataType = '';

  
  public function setGet(GoogleCloudApigeeV1AccessGet $get)
  {
    $this->get = $get;
  }
  
  public function getGet()
  {
    return $this->get;
  }
  
  public function setRemove(GoogleCloudApigeeV1AccessRemove $remove)
  {
    $this->remove = $remove;
  }
  
  public function getRemove()
  {
    return $this->remove;
  }
  
  public function setSet(GoogleCloudApigeeV1AccessSet $set)
  {
    $this->set = $set;
  }
  
  public function getSet()
  {
    return $this->set;
  }
}


class_alias(GoogleCloudApigeeV1Access::class, 'Google_Service_Apigee_GoogleCloudApigeeV1Access');
