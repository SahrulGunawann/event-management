<?php


namespace Google\Service\FactCheckTools;

class GoogleFactcheckingFactchecktoolsV1alpha1FactCheckedClaimImageSearchResponseResult extends \Google\Model
{
  protected $claimType = GoogleFactcheckingFactchecktoolsV1alpha1Claim::class;
  protected $claimDataType = '';

  
  public function setClaim(GoogleFactcheckingFactchecktoolsV1alpha1Claim $claim)
  {
    $this->claim = $claim;
  }
  
  public function getClaim()
  {
    return $this->claim;
  }
}


class_alias(GoogleFactcheckingFactchecktoolsV1alpha1FactCheckedClaimImageSearchResponseResult::class, 'Google_Service_FactCheckTools_GoogleFactcheckingFactchecktoolsV1alpha1FactCheckedClaimImageSearchResponseResult');
