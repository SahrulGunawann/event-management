<?php


namespace Google\Service\Compute;

class XpnResourceId extends \Google\Model
{
  public const TYPE_PROJECT = 'PROJECT';
  public const TYPE_XPN_RESOURCE_TYPE_UNSPECIFIED = 'XPN_RESOURCE_TYPE_UNSPECIFIED';
  
  public $id;
  
  public $type;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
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


class_alias(XpnResourceId::class, 'Google_Service_Compute_XpnResourceId');
