<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0CommonDeviceInfo extends \Google\Model
{
  
  public const TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const TYPE_UNKNOWN = 'UNKNOWN';
  
  public const TYPE_MOBILE = 'MOBILE';
  
  public const TYPE_TABLET = 'TABLET';
  
  public const TYPE_DESKTOP = 'DESKTOP';
  
  public const TYPE_CONNECTED_TV = 'CONNECTED_TV';
  
  public const TYPE_OTHER = 'OTHER';
  
  public $type;

  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleAdsSearchads360V0CommonDeviceInfo::class, 'Google_Service_SA360_GoogleAdsSearchads360V0CommonDeviceInfo');
