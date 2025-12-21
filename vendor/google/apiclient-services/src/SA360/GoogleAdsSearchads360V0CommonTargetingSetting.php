<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0CommonTargetingSetting extends \Google\Collection
{
  protected $collection_key = 'targetRestrictions';
  protected $targetRestrictionsType = GoogleAdsSearchads360V0CommonTargetRestriction::class;
  protected $targetRestrictionsDataType = 'array';

  
  public function setTargetRestrictions($targetRestrictions)
  {
    $this->targetRestrictions = $targetRestrictions;
  }
  
  public function getTargetRestrictions()
  {
    return $this->targetRestrictions;
  }
}


class_alias(GoogleAdsSearchads360V0CommonTargetingSetting::class, 'Google_Service_SA360_GoogleAdsSearchads360V0CommonTargetingSetting');
