<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0CommonListingGroupInfo extends \Google\Model
{
  
  public const TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const TYPE_UNKNOWN = 'UNKNOWN';
  
  public const TYPE_SUBDIVISION = 'SUBDIVISION';
  
  public const TYPE_UNIT = 'UNIT';
  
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


class_alias(GoogleAdsSearchads360V0CommonListingGroupInfo::class, 'Google_Service_SA360_GoogleAdsSearchads360V0CommonListingGroupInfo');
