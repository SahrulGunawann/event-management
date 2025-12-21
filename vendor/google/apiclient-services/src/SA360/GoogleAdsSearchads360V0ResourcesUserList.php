<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesUserList extends \Google\Model
{
  
  public const TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const TYPE_UNKNOWN = 'UNKNOWN';
  
  public const TYPE_REMARKETING = 'REMARKETING';
  
  public const TYPE_LOGICAL = 'LOGICAL';
  
  public const TYPE_EXTERNAL_REMARKETING = 'EXTERNAL_REMARKETING';
  
  public const TYPE_RULE_BASED = 'RULE_BASED';
  
  public const TYPE_SIMILAR = 'SIMILAR';
  
  public const TYPE_CRM_BASED = 'CRM_BASED';
  
  public $id;
  
  public $name;
  
  public $resourceName;
  
  public $type;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesUserList::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesUserList');
