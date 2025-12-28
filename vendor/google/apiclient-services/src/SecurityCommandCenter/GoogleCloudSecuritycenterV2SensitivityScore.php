<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2SensitivityScore extends \Google\Model
{
  
  public const SCORE_SENSITIVITY_SCORE_LEVEL_UNSPECIFIED = 'SENSITIVITY_SCORE_LEVEL_UNSPECIFIED';
  
  public const SCORE_SENSITIVITY_LOW = 'SENSITIVITY_LOW';
  
  public const SCORE_SENSITIVITY_UNKNOWN = 'SENSITIVITY_UNKNOWN';
  
  public const SCORE_SENSITIVITY_MODERATE = 'SENSITIVITY_MODERATE';
  
  public const SCORE_SENSITIVITY_HIGH = 'SENSITIVITY_HIGH';
  
  public $score;

  
  public function setScore($score)
  {
    $this->score = $score;
  }
  
  public function getScore()
  {
    return $this->score;
  }
}


class_alias(GoogleCloudSecuritycenterV2SensitivityScore::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2SensitivityScore');
