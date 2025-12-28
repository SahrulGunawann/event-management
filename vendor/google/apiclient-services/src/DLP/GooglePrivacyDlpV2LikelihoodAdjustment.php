<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2LikelihoodAdjustment extends \Google\Model
{
  
  public const FIXED_LIKELIHOOD_LIKELIHOOD_UNSPECIFIED = 'LIKELIHOOD_UNSPECIFIED';
  
  public const FIXED_LIKELIHOOD_VERY_UNLIKELY = 'VERY_UNLIKELY';
  
  public const FIXED_LIKELIHOOD_UNLIKELY = 'UNLIKELY';
  
  public const FIXED_LIKELIHOOD_POSSIBLE = 'POSSIBLE';
  
  public const FIXED_LIKELIHOOD_LIKELY = 'LIKELY';
  
  public const FIXED_LIKELIHOOD_VERY_LIKELY = 'VERY_LIKELY';
  
  public $fixedLikelihood;
  
  public $relativeLikelihood;

  
  public function setFixedLikelihood($fixedLikelihood)
  {
    $this->fixedLikelihood = $fixedLikelihood;
  }
  
  public function getFixedLikelihood()
  {
    return $this->fixedLikelihood;
  }
  
  public function setRelativeLikelihood($relativeLikelihood)
  {
    $this->relativeLikelihood = $relativeLikelihood;
  }
  
  public function getRelativeLikelihood()
  {
    return $this->relativeLikelihood;
  }
}


class_alias(GooglePrivacyDlpV2LikelihoodAdjustment::class, 'Google_Service_DLP_GooglePrivacyDlpV2LikelihoodAdjustment');
