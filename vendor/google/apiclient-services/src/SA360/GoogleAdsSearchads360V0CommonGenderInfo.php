<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0CommonGenderInfo extends \Google\Model
{
  
  public const TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const TYPE_UNKNOWN = 'UNKNOWN';
  
  public const TYPE_MALE = 'MALE';
  
  public const TYPE_FEMALE = 'FEMALE';
  
  public const TYPE_UNDETERMINED = 'UNDETERMINED';
  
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


class_alias(GoogleAdsSearchads360V0CommonGenderInfo::class, 'Google_Service_SA360_GoogleAdsSearchads360V0CommonGenderInfo');
