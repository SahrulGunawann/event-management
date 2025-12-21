<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1SkuGroup extends \Google\Model
{
  
  public $displayName;
  
  public $name;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudChannelV1SkuGroup::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1SkuGroup');
