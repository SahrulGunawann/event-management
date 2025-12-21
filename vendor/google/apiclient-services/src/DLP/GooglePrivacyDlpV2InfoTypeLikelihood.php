<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2InfoTypeLikelihood extends \Google\Model
{
  
  public const MIN_LIKELIHOOD_LIKELIHOOD_UNSPECIFIED = 'LIKELIHOOD_UNSPECIFIED';
  
  public const MIN_LIKELIHOOD_VERY_UNLIKELY = 'VERY_UNLIKELY';
  
  public const MIN_LIKELIHOOD_UNLIKELY = 'UNLIKELY';
  
  public const MIN_LIKELIHOOD_POSSIBLE = 'POSSIBLE';
  
  public const MIN_LIKELIHOOD_LIKELY = 'LIKELY';
  
  public const MIN_LIKELIHOOD_VERY_LIKELY = 'VERY_LIKELY';
  protected $infoTypeType = GooglePrivacyDlpV2InfoType::class;
  protected $infoTypeDataType = '';
  
  public $minLikelihood;

  
  public function setInfoType(GooglePrivacyDlpV2InfoType $infoType)
  {
    $this->infoType = $infoType;
  }
  
  public function getInfoType()
  {
    return $this->infoType;
  }
  
  public function setMinLikelihood($minLikelihood)
  {
    $this->minLikelihood = $minLikelihood;
  }
  
  public function getMinLikelihood()
  {
    return $this->minLikelihood;
  }
}


class_alias(GooglePrivacyDlpV2InfoTypeLikelihood::class, 'Google_Service_DLP_GooglePrivacyDlpV2InfoTypeLikelihood');
