<?php


namespace Google\Service\Connectors;

class EntityWithACL extends \Google\Model
{
  protected $internal_gapi_mappings = [
        "aclInfo" => "acl_info",
  ];
  protected $aclInfoType = AclInfo::class;
  protected $aclInfoDataType = '';
  
  public $id;
  
  public $jsonData;

  
  public function setAclInfo(AclInfo $aclInfo)
  {
    $this->aclInfo = $aclInfo;
  }
  
  public function getAclInfo()
  {
    return $this->aclInfo;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setJsonData($jsonData)
  {
    $this->jsonData = $jsonData;
  }
  
  public function getJsonData()
  {
    return $this->jsonData;
  }
}


class_alias(EntityWithACL::class, 'Google_Service_Connectors_EntityWithACL');
