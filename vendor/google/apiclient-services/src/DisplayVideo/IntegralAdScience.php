<?php


namespace Google\Service\DisplayVideo;

class IntegralAdScience extends \Google\Collection
{
  
  public const DISPLAY_VIEWABILITY_PERFORMANCE_VIEWABILITY_UNSPECIFIED = 'PERFORMANCE_VIEWABILITY_UNSPECIFIED';
  
  public const DISPLAY_VIEWABILITY_PERFORMANCE_VIEWABILITY_40 = 'PERFORMANCE_VIEWABILITY_40';
  
  public const DISPLAY_VIEWABILITY_PERFORMANCE_VIEWABILITY_50 = 'PERFORMANCE_VIEWABILITY_50';
  
  public const DISPLAY_VIEWABILITY_PERFORMANCE_VIEWABILITY_60 = 'PERFORMANCE_VIEWABILITY_60';
  
  public const DISPLAY_VIEWABILITY_PERFORMANCE_VIEWABILITY_70 = 'PERFORMANCE_VIEWABILITY_70';
  
  public const EXCLUDED_AD_FRAUD_RISK_SUSPICIOUS_ACTIVITY_UNSPECIFIED = 'SUSPICIOUS_ACTIVITY_UNSPECIFIED';
  
  public const EXCLUDED_AD_FRAUD_RISK_SUSPICIOUS_ACTIVITY_HR = 'SUSPICIOUS_ACTIVITY_HR';
  
  public const EXCLUDED_AD_FRAUD_RISK_SUSPICIOUS_ACTIVITY_HMR = 'SUSPICIOUS_ACTIVITY_HMR';
  
  public const EXCLUDED_AD_FRAUD_RISK_SUSPICIOUS_ACTIVITY_FD = 'SUSPICIOUS_ACTIVITY_FD';
  
  public const EXCLUDED_ADULT_RISK_ADULT_UNSPECIFIED = 'ADULT_UNSPECIFIED';
  
  public const EXCLUDED_ADULT_RISK_ADULT_HR = 'ADULT_HR';
  
  public const EXCLUDED_ADULT_RISK_ADULT_HMR = 'ADULT_HMR';
  
  public const EXCLUDED_ALCOHOL_RISK_ALCOHOL_UNSPECIFIED = 'ALCOHOL_UNSPECIFIED';
  
  public const EXCLUDED_ALCOHOL_RISK_ALCOHOL_HR = 'ALCOHOL_HR';
  
  public const EXCLUDED_ALCOHOL_RISK_ALCOHOL_HMR = 'ALCOHOL_HMR';
  
  public const EXCLUDED_DRUGS_RISK_DRUGS_UNSPECIFIED = 'DRUGS_UNSPECIFIED';
  
  public const EXCLUDED_DRUGS_RISK_DRUGS_HR = 'DRUGS_HR';
  
  public const EXCLUDED_DRUGS_RISK_DRUGS_HMR = 'DRUGS_HMR';
  
  public const EXCLUDED_GAMBLING_RISK_GAMBLING_UNSPECIFIED = 'GAMBLING_UNSPECIFIED';
  
  public const EXCLUDED_GAMBLING_RISK_GAMBLING_HR = 'GAMBLING_HR';
  
  public const EXCLUDED_GAMBLING_RISK_GAMBLING_HMR = 'GAMBLING_HMR';
  
  public const EXCLUDED_HATE_SPEECH_RISK_HATE_SPEECH_UNSPECIFIED = 'HATE_SPEECH_UNSPECIFIED';
  
  public const EXCLUDED_HATE_SPEECH_RISK_HATE_SPEECH_HR = 'HATE_SPEECH_HR';
  
  public const EXCLUDED_HATE_SPEECH_RISK_HATE_SPEECH_HMR = 'HATE_SPEECH_HMR';
  
  public const EXCLUDED_ILLEGAL_DOWNLOADS_RISK_ILLEGAL_DOWNLOADS_UNSPECIFIED = 'ILLEGAL_DOWNLOADS_UNSPECIFIED';
  
  public const EXCLUDED_ILLEGAL_DOWNLOADS_RISK_ILLEGAL_DOWNLOADS_HR = 'ILLEGAL_DOWNLOADS_HR';
  
  public const EXCLUDED_ILLEGAL_DOWNLOADS_RISK_ILLEGAL_DOWNLOADS_HMR = 'ILLEGAL_DOWNLOADS_HMR';
  
  public const EXCLUDED_OFFENSIVE_LANGUAGE_RISK_OFFENSIVE_LANGUAGE_UNSPECIFIED = 'OFFENSIVE_LANGUAGE_UNSPECIFIED';
  
  public const EXCLUDED_OFFENSIVE_LANGUAGE_RISK_OFFENSIVE_LANGUAGE_HR = 'OFFENSIVE_LANGUAGE_HR';
  
  public const EXCLUDED_OFFENSIVE_LANGUAGE_RISK_OFFENSIVE_LANGUAGE_HMR = 'OFFENSIVE_LANGUAGE_HMR';
  
  public const EXCLUDED_VIOLENCE_RISK_VIOLENCE_UNSPECIFIED = 'VIOLENCE_UNSPECIFIED';
  
  public const EXCLUDED_VIOLENCE_RISK_VIOLENCE_HR = 'VIOLENCE_HR';
  
  public const EXCLUDED_VIOLENCE_RISK_VIOLENCE_HMR = 'VIOLENCE_HMR';
  
  public const TRAQ_SCORE_OPTION_TRAQ_UNSPECIFIED = 'TRAQ_UNSPECIFIED';
  
  public const TRAQ_SCORE_OPTION_TRAQ_250 = 'TRAQ_250';
  
  public const TRAQ_SCORE_OPTION_TRAQ_500 = 'TRAQ_500';
  
  public const TRAQ_SCORE_OPTION_TRAQ_600 = 'TRAQ_600';
  
  public const TRAQ_SCORE_OPTION_TRAQ_700 = 'TRAQ_700';
  
  public const TRAQ_SCORE_OPTION_TRAQ_750 = 'TRAQ_750';
  
  public const TRAQ_SCORE_OPTION_TRAQ_875 = 'TRAQ_875';
  
  public const TRAQ_SCORE_OPTION_TRAQ_1000 = 'TRAQ_1000';
  
  public const VIDEO_VIEWABILITY_VIDEO_VIEWABILITY_UNSPECIFIED = 'VIDEO_VIEWABILITY_UNSPECIFIED';
  
  public const VIDEO_VIEWABILITY_VIDEO_VIEWABILITY_40 = 'VIDEO_VIEWABILITY_40';
  
  public const VIDEO_VIEWABILITY_VIDEO_VIEWABILITY_50 = 'VIDEO_VIEWABILITY_50';
  
  public const VIDEO_VIEWABILITY_VIDEO_VIEWABILITY_60 = 'VIDEO_VIEWABILITY_60';
  
  public const VIDEO_VIEWABILITY_VIDEO_VIEWABILITY_70 = 'VIDEO_VIEWABILITY_70';
  protected $collection_key = 'qualitySyncCustomSegmentId';
  
  public $customSegmentId;
  
  public $displayViewability;
  
  public $excludeUnrateable;
  
  public $excludedAdFraudRisk;
  
  public $excludedAdultRisk;
  
  public $excludedAlcoholRisk;
  
  public $excludedDrugsRisk;
  
  public $excludedGamblingRisk;
  
  public $excludedHateSpeechRisk;
  
  public $excludedIllegalDownloadsRisk;
  
  public $excludedOffensiveLanguageRisk;
  
  public $excludedViolenceRisk;
  
  public $qualitySyncCustomSegmentId;
  
  public $traqScoreOption;
  
  public $videoViewability;

  
  public function setCustomSegmentId($customSegmentId)
  {
    $this->customSegmentId = $customSegmentId;
  }
  
  public function getCustomSegmentId()
  {
    return $this->customSegmentId;
  }
  
  public function setDisplayViewability($displayViewability)
  {
    $this->displayViewability = $displayViewability;
  }
  
  public function getDisplayViewability()
  {
    return $this->displayViewability;
  }
  
  public function setExcludeUnrateable($excludeUnrateable)
  {
    $this->excludeUnrateable = $excludeUnrateable;
  }
  
  public function getExcludeUnrateable()
  {
    return $this->excludeUnrateable;
  }
  
  public function setExcludedAdFraudRisk($excludedAdFraudRisk)
  {
    $this->excludedAdFraudRisk = $excludedAdFraudRisk;
  }
  
  public function getExcludedAdFraudRisk()
  {
    return $this->excludedAdFraudRisk;
  }
  
  public function setExcludedAdultRisk($excludedAdultRisk)
  {
    $this->excludedAdultRisk = $excludedAdultRisk;
  }
  
  public function getExcludedAdultRisk()
  {
    return $this->excludedAdultRisk;
  }
  
  public function setExcludedAlcoholRisk($excludedAlcoholRisk)
  {
    $this->excludedAlcoholRisk = $excludedAlcoholRisk;
  }
  
  public function getExcludedAlcoholRisk()
  {
    return $this->excludedAlcoholRisk;
  }
  
  public function setExcludedDrugsRisk($excludedDrugsRisk)
  {
    $this->excludedDrugsRisk = $excludedDrugsRisk;
  }
  
  public function getExcludedDrugsRisk()
  {
    return $this->excludedDrugsRisk;
  }
  
  public function setExcludedGamblingRisk($excludedGamblingRisk)
  {
    $this->excludedGamblingRisk = $excludedGamblingRisk;
  }
  
  public function getExcludedGamblingRisk()
  {
    return $this->excludedGamblingRisk;
  }
  
  public function setExcludedHateSpeechRisk($excludedHateSpeechRisk)
  {
    $this->excludedHateSpeechRisk = $excludedHateSpeechRisk;
  }
  
  public function getExcludedHateSpeechRisk()
  {
    return $this->excludedHateSpeechRisk;
  }
  
  public function setExcludedIllegalDownloadsRisk($excludedIllegalDownloadsRisk)
  {
    $this->excludedIllegalDownloadsRisk = $excludedIllegalDownloadsRisk;
  }
  
  public function getExcludedIllegalDownloadsRisk()
  {
    return $this->excludedIllegalDownloadsRisk;
  }
  
  public function setExcludedOffensiveLanguageRisk($excludedOffensiveLanguageRisk)
  {
    $this->excludedOffensiveLanguageRisk = $excludedOffensiveLanguageRisk;
  }
  
  public function getExcludedOffensiveLanguageRisk()
  {
    return $this->excludedOffensiveLanguageRisk;
  }
  
  public function setExcludedViolenceRisk($excludedViolenceRisk)
  {
    $this->excludedViolenceRisk = $excludedViolenceRisk;
  }
  
  public function getExcludedViolenceRisk()
  {
    return $this->excludedViolenceRisk;
  }
  
  public function setQualitySyncCustomSegmentId($qualitySyncCustomSegmentId)
  {
    $this->qualitySyncCustomSegmentId = $qualitySyncCustomSegmentId;
  }
  
  public function getQualitySyncCustomSegmentId()
  {
    return $this->qualitySyncCustomSegmentId;
  }
  
  public function setTraqScoreOption($traqScoreOption)
  {
    $this->traqScoreOption = $traqScoreOption;
  }
  
  public function getTraqScoreOption()
  {
    return $this->traqScoreOption;
  }
  
  public function setVideoViewability($videoViewability)
  {
    $this->videoViewability = $videoViewability;
  }
  
  public function getVideoViewability()
  {
    return $this->videoViewability;
  }
}


class_alias(IntegralAdScience::class, 'Google_Service_DisplayVideo_IntegralAdScience');
